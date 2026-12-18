<?php

use App\Mail\TicketRegistered;
use App\Models\TicketRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

const SUPABASE_USER_ID = '7d3b6a3e-1f2c-4c5d-9e8f-0a1b2c3d4e5f';

beforeEach(function () {
    $this->withSession(['supabase' => [
        'access_token' => 'test-access-token',
        'refresh_token' => 'test-refresh-token',
        'expires_at' => time() + 3600,
        'user' => ['id' => SUPABASE_USER_ID, 'email' => 'budi@example.com', 'name' => 'Budi Santoso'],
    ]]);
});

test('registration form can be displayed', function () {
    $this->get(route('tickets.create'))
        ->assertOk()
        ->assertSee('Registrasi Tiket Konser')
        ->assertSee('Tiket saya')
        ->assertSee('value="budi@example.com"', false);
});

test('ticket registration can be stored', function () {
    Mail::fake();

    $this->post(route('tickets.store'), [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'phone' => '081234567890',
        'category' => 'vip',
        'quantity' => 2,
    ])->assertRedirect(route('tickets.create'))
        ->assertSessionHas('success');

    expect(TicketRegistration::where('email', 'budi@example.com')->value('user_id'))->toBe(SUPABASE_USER_ID);

    Mail::assertSent(TicketRegistered::class, fn (TicketRegistered $mail) => $mail->hasTo('budi@example.com'));
});

test('registration email contains the ticket details', function () {
    $ticketRegistration = TicketRegistration::factory()->create(['category' => 'vip', 'quantity' => 2]);

    (new TicketRegistered($ticketRegistration))
        ->assertSeeInHtml($ticketRegistration->name)
        ->assertSeeInHtml('VIP')
        ->assertSeeInHtml('#'.$ticketRegistration->id);
});

test('invalid registration shows validation errors', function () {
    $this->post(route('tickets.store'), ['quantity' => 10])
        ->assertSessionHasErrors(['name', 'email', 'phone', 'category', 'quantity']);
});

test('ticket submissions are rate limited because each one sends an email', function () {
    foreach (range(1, 5) as $attempt) {
        $this->post(route('tickets.store'))->assertRedirect();
    }

    $this->post(route('tickets.store'))->assertTooManyRequests();
});
