<?php

use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config([
        'services.supabase.url' => 'https://example-ref.supabase.co',
        'services.supabase.key' => 'sb_publishable_test',
    ]);
});

function supabaseTokenResponse(array $overrides = []): array
{
    return array_merge([
        'access_token' => 'new-access-token',
        'refresh_token' => 'new-refresh-token',
        'expires_at' => time() + 3600,
        'user' => [
            'id' => '7d3b6a3e-1f2c-4c5d-9e8f-0a1b2c3d4e5f',
            'email' => 'budi@example.com',
            'user_metadata' => ['full_name' => 'Budi Santoso'],
        ],
    ], $overrides);
}

test('guests are redirected to the login page', function () {
    $this->get(route('tickets.create'))->assertRedirect(route('login'));
    $this->post(route('tickets.store'))->assertRedirect(route('login'));
});

test('login page shows google and email options', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Login with Google')
        ->assertSee(route('auth.google'));
});

test('privacy policy page is public', function () {
    $this->get(route('privacy'))->assertOk()->assertSee('Kebijakan Privasi');
});

test('email login stores the supabase session', function () {
    Http::fake(['example-ref.supabase.co/auth/v1/token*' => Http::response(supabaseTokenResponse())]);

    $this->post(route('login.store'), ['email' => 'budi@example.com', 'password' => 'secret123'])
        ->assertRedirect(route('tickets.create'))
        ->assertSessionHas('supabase.user.name', 'Budi Santoso')
        ->assertSessionHas('supabase.access_token', 'new-access-token');

    Http::assertSent(fn ($request) => str_contains($request->url(), 'grant_type=password')
        && $request->hasHeader('apikey', 'sb_publishable_test'));
});

test('failed login shows the supabase error', function () {
    Http::fake(['*' => Http::response(['error_code' => 'invalid_credentials', 'msg' => 'Invalid login credentials'], 400)]);

    $this->post(route('login.store'), ['email' => 'budi@example.com', 'password' => 'wrong'])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors(['auth' => 'Invalid login credentials'])
        ->assertSessionMissing('supabase');
});

test('register logs the user in when email confirmation is off', function () {
    Http::fake(['example-ref.supabase.co/auth/v1/signup' => Http::response(supabaseTokenResponse())]);

    $this->post(route('register'), ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'password' => 'secret123'])
        ->assertRedirect(route('tickets.create'))
        ->assertSessionHas('supabase.user.email', 'budi@example.com');

    Http::assertSent(fn ($request) => $request['data'] === ['display_name' => 'Budi Santoso']);
});

test('register without a session asks for email verification', function () {
    Http::fake(['*' => Http::response(['id' => 'abc', 'email' => 'budi@example.com'])]);

    $this->post(route('register'), ['name' => 'Budi', 'email' => 'budi@example.com', 'password' => 'secret123'])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('auth')
        ->assertSessionMissing('supabase');
});

test('google login redirects to supabase with a pkce challenge', function () {
    $response = $this->get(route('auth.google'));

    $verifier = session('supabase_pkce_verifier');
    $location = $response->headers->get('Location');
    parse_str(parse_url($location, PHP_URL_QUERY), $query);

    expect($location)->toStartWith('https://example-ref.supabase.co/auth/v1/authorize?')
        ->and($query['provider'])->toBe('google')
        ->and($query['redirect_to'])->toBe(route('auth.callback'))
        ->and($query['code_challenge'])->toBe(rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '='));
});

test('google callback exchanges the code for a session', function () {
    Http::fake(['example-ref.supabase.co/auth/v1/token*' => Http::response(supabaseTokenResponse())]);

    $this->withSession(['supabase_pkce_verifier' => 'the-verifier'])
        ->get(route('auth.callback', ['code' => 'auth-code-123']))
        ->assertRedirect(route('tickets.create'))
        ->assertSessionHas('supabase.user.id', '7d3b6a3e-1f2c-4c5d-9e8f-0a1b2c3d4e5f');

    Http::assertSent(fn ($request) => str_contains($request->url(), 'grant_type=pkce')
        && $request['auth_code'] === 'auth-code-123'
        && $request['code_verifier'] === 'the-verifier');
});

test('google callback without a code goes back to login', function () {
    $this->get(route('auth.callback', ['error_description' => 'Access denied']))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors(['auth' => 'Access denied']);
});

test('expired access token is refreshed before the page loads', function () {
    Http::fake(['example-ref.supabase.co/auth/v1/token*' => Http::response(supabaseTokenResponse())]);

    $this->withSession(['supabase' => [
        'access_token' => 'old', 'refresh_token' => 'old-refresh', 'expires_at' => time() - 10,
        'user' => ['id' => 'x', 'email' => 'budi@example.com', 'name' => ''],
    ]])->get(route('tickets.create'))
        ->assertOk()
        ->assertSessionHas('supabase.access_token', 'new-access-token');

    Http::assertSent(fn ($request) => $request['refresh_token'] === 'old-refresh');
});

test('refresh failure sends the user back to login', function () {
    Http::fake(['*' => Http::response(['msg' => 'Invalid Refresh Token'], 400)]);

    $this->withSession(['supabase' => [
        'access_token' => 'old', 'refresh_token' => 'revoked', 'expires_at' => time() - 10,
        'user' => ['id' => 'x', 'email' => 'budi@example.com', 'name' => ''],
    ]])->get(route('tickets.create'))
        ->assertRedirect(route('login'))
        ->assertSessionMissing('supabase');
});

test('logout revokes the supabase session and clears the laravel session', function () {
    Http::fake(['*' => Http::response(null, 204)]);

    $this->withSession(['supabase' => ['access_token' => 'tok', 'refresh_token' => 'r', 'expires_at' => time() + 3600, 'user' => ['id' => 'x', 'email' => 'e', 'name' => '']]])
        ->post(route('logout'))
        ->assertRedirect(route('login'))
        ->assertSessionMissing('supabase');

    Http::assertSent(fn ($request) => str_ends_with($request->url(), '/auth/v1/logout') && $request->hasHeader('Authorization', 'Bearer tok'));
});

test('unreachable supabase shows a login error instead of a server error', function () {
    Http::fake(['*' => Http::failedConnection()]);

    $this->post(route('login.store'), ['email' => 'budi@example.com', 'password' => 'rahasia123'])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('auth');
});

test('unreachable supabase during refresh sends the user back to login', function () {
    Http::fake(['*' => Http::failedConnection()]);

    $this->withSession(['supabase' => [
        'access_token' => 'old', 'refresh_token' => 'r', 'expires_at' => time() - 10,
        'user' => ['id' => 'x', 'email' => 'budi@example.com', 'name' => ''],
    ]])->get(route('tickets.create'))
        ->assertRedirect(route('login'))
        ->assertSessionMissing('supabase');
});
