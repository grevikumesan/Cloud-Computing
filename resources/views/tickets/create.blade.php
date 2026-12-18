@extends('layouts.app')

@section('title', 'Registrasi Tiket Konser')

@section('content')
@php($firstName = $user['name'] ? Str::before($user['name'], ' ') : Str::before($user['email'], '@'))

<div class="w-full max-w-4xl">
    <header class="mb-8 flex items-start justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-3xl font-semibold tracking-tight">Halo, {{ $firstName }}.</h1>
            <p class="mt-2 truncate text-muted-foreground">Masuk sebagai {{ $user['email'] }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-ghost">Keluar</button>
        </form>
    </header>

    <div class="grid items-start gap-6 md:grid-cols-[1fr_20rem]">
        <section aria-labelledby="form-title" class="card p-6 sm:p-8">
            <h2 id="form-title" class="text-xl font-semibold">Pesan tiket</h2>
            <p class="mt-1 text-sm text-muted-foreground">Semua kolom wajib diisi. Konfirmasi akan dikirim ke email kamu.</p>

            @if (session('success'))
                <div role="status" class="alert mt-5 border-live/30 bg-live/5 text-live">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="alert mt-5 border-destructive/30 bg-destructive/5 text-destructive">
                    Ada isian yang perlu diperbaiki, cek kolom bertanda merah.
                </div>
            @endif

            <form method="POST" action="{{ route('tickets.store') }}" class="mt-6 space-y-5" novalidate>
                @csrf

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

                <div class="grid grid-cols-3 gap-5">
                    <div class="col-span-2">
                        <label for="category" class="label">Kategori</label>
                        <select id="category" name="category" required class="input"
                            @error('category') aria-invalid="true" aria-describedby="category-error" @enderror>
                            <option value="" disabled @selected(! old('category'))>Pilih kategori</option>
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category') <p id="category-error" class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="quantity" class="label">Jumlah</label>
                        <input id="quantity" name="quantity" type="number" min="1" max="4" value="{{ old('quantity', 1) }}" required
                            class="input" aria-describedby="quantity-hint @error('quantity') quantity-error @enderror"
                            @error('quantity') aria-invalid="true" @enderror>
                        @error('quantity') <p id="quantity-error" class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <p id="quantity-hint" class="-mt-3 text-sm text-muted-foreground">Maksimal 4 tiket per pesanan.</p>

                <button type="submit" class="btn btn-primary h-11 w-full text-base">Pesan tiket</button>
            </form>
        </section>

        {{-- Filled and kept in sync by resources/js/app.js through Supabase Realtime --}}
        <section id="live-tickets" aria-labelledby="live-tickets-title"
            data-url="{{ config('services.supabase.url') }}"
            data-key="{{ config('services.supabase.key') }}"
            data-token="{{ session('supabase.access_token') }}"
            data-categories='@json($categories)'>
            <header class="mb-4 flex items-center justify-between gap-3">
                <h2 id="live-tickets-title" class="text-xl font-semibold">Tiket saya</h2>
                <span data-status role="status" class="badge"><span class="dot"></span><span data-status-text>Menghubungkan</span></span>
            </header>
            <ul data-list class="space-y-3"></ul>
            <p data-empty hidden class="rounded-md border border-dashed border-input px-4 py-8 text-center text-sm text-muted-foreground">
                Belum ada tiket. Begitu kamu memesan, tiketnya langsung muncul di sini.
            </p>
        </section>
    </div>
</div>
@endsection
