@extends('layouts.app')

@section('title', 'Registrasi Tiket Konser')

@section('content')
@include('partials.event-header')

<div class="mx-auto grid max-w-6xl gap-8 px-4 py-8 sm:px-6 md:grid-cols-[1fr_24rem] md:items-start">
    <form id="ticket-form" method="POST" action="{{ route('tickets.store') }}" class="space-y-8" novalidate>
        @csrf

        @if (session('success'))
            <div role="status" class="alert border-live/30 bg-live/5 text-live">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div role="alert" class="alert border-destructive/30 bg-destructive/5 text-destructive">
                Ada isian yang perlu diperbaiki, cek bagian yang bertanda merah.
            </div>
        @endif

        <section aria-labelledby="pick-title">
            <h2 id="pick-title" class="text-xl font-semibold">Pilih tiket</h2>

            <fieldset class="mt-4" @error('category') aria-describedby="category-error" @enderror>
                <legend class="sr-only">Kategori</legend>
                <div class="space-y-3">
                    @foreach ($categories as $value => $label)
                        @php([$name, $price] = explode(' — ', $label))
                        <label class="ticket-option cursor-pointer">
                            <input type="radio" name="category" value="{{ $value }}" required class="size-4 accent-primary"
                                data-name="{{ $name }}" data-price="{{ preg_replace('/\D/', '', $price) }}"
                                @checked(old('category') === $value) @error('category') aria-invalid="true" @enderror>
                            <span class="flex-1 font-semibold">{{ $name }}</span>
                            <span class="font-semibold tabular-nums">{{ $price }}</span>
                        </label>
                    @endforeach
                </div>
                @error('category') <p id="category-error" class="field-error">{{ $message }}</p> @enderror
            </fieldset>

            <div class="mt-6">
                <label for="quantity" class="label">Jumlah tiket</label>
                <div class="flex items-center gap-2">
                    <button type="button" class="btn btn-outline size-10 p-0 text-lg" data-step="-1" aria-label="Kurangi jumlah">−</button>
                    <input id="quantity" name="quantity" type="number" min="1" max="4" value="{{ old('quantity', 1) }}" required
                        class="input w-16 text-center tabular-nums" aria-describedby="quantity-hint @error('quantity') quantity-error @enderror"
                        @error('quantity') aria-invalid="true" @enderror>
                    <button type="button" class="btn btn-outline size-10 p-0 text-lg" data-step="1" aria-label="Tambah jumlah">+</button>
                </div>
                <p id="quantity-hint" class="mt-1.5 text-sm text-muted-foreground">Maksimal 4 tiket per pesanan.</p>
                @error('quantity') <p id="quantity-error" class="field-error">{{ $message }}</p> @enderror
            </div>
        </section>

        <section aria-labelledby="buyer-title" class="card space-y-5 p-6">
            <div>
                <h2 id="buyer-title" class="text-xl font-semibold">Data pemesan</h2>
                <p class="mt-1 text-sm text-muted-foreground">Konfirmasi pesanan dikirim ke email ini.</p>
            </div>

            <div>
                <label for="name" class="label">Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user['name']) }}" autocomplete="name" required
                    placeholder="Sesuai KTP" class="input"
                    @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name') <p id="name-error" class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user['email']) }}" autocomplete="email" required
                        placeholder="nama@email.com" class="input"
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email') <p id="email-error" class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="phone" class="label">Nomor HP</label>
                    <input id="phone" name="phone" type="tel" inputmode="numeric" value="{{ old('phone') }}" autocomplete="tel" required
                        placeholder="081234567890" class="input"
                        @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                    @error('phone') <p id="phone-error" class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>
    </form>

    <aside class="space-y-8 md:-mt-32">
        <section aria-labelledby="summary-title" class="card p-6">
            <h2 id="summary-title" class="font-semibold">Ringkasan pesanan</h2>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-muted-foreground">Kategori</dt><dd data-summary-category>Belum dipilih</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-muted-foreground">Jumlah</dt><dd data-summary-quantity>1 tiket</dd></div>
            </dl>
            <div class="mt-4 flex items-baseline justify-between border-t border-border pt-4">
                <span class="font-medium">Total</span>
                <span class="text-2xl font-semibold tabular-nums" data-summary-total>Rp0</span>
            </div>
            <button type="submit" form="ticket-form" class="btn btn-primary mt-5 h-11 w-full text-base">Pesan tiket</button>
        </section>

        {{-- Filled and kept in sync by resources/js/app.js through Supabase Realtime --}}
        <section id="live-tickets" aria-labelledby="live-tickets-title"
            data-url="{{ config('services.supabase.url') }}"
            data-key="{{ config('services.supabase.key') }}"
            data-token="{{ session('supabase.access_token') }}"
            data-categories='@json($categories)'>
            <h2 id="live-tickets-title" class="mb-4 text-xl font-semibold">Tiket saya</h2>
            <ul data-list class="space-y-3"></ul>
            <p data-empty hidden class="text-sm text-muted-foreground">
                Belum ada tiket. Begitu kamu memesan, tiketnya langsung muncul di sini.
            </p>
        </section>
    </aside>
</div>
@endsection
