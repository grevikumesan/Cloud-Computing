@extends('layouts.app')

@section('title', 'Login')

@section('content')
@include('partials.event-header')

<div class="mx-auto grid max-w-6xl gap-8 px-4 py-8 sm:px-6 md:grid-cols-[1fr_24rem] md:items-start">
    <section aria-labelledby="categories-title">
        <h2 id="categories-title" class="text-xl font-semibold">Kategori tiket</h2>
        <p class="mt-1 text-sm text-muted-foreground">Masuk untuk memesan. Maksimal 4 tiket per pesanan.</p>

        <ul class="mt-4 space-y-3">
            @foreach ($categories as $value => $label)
                @php([$name, $price] = explode(' — ', $label))
                <li class="ticket-option">
                    <span class="flex-1 font-semibold">{{ $name }}</span>
                    <span class="font-semibold tabular-nums">{{ $price }}</span>
                </li>
            @endforeach
        </ul>
    </section>

    <aside class="card order-first p-6 md:order-none md:-mt-32">
        <p class="text-sm text-muted-foreground">Harga mulai dari</p>
        <p class="text-2xl font-semibold tabular-nums">{{ Str::after(Arr::first($categories), ' — ') }}</p>

        <hr class="my-5 border-border">

        <h2 class="font-semibold">Masuk untuk memesan</h2>

        @if ($errors->any())
            <div role="alert" class="alert mt-4 border-destructive/30 bg-destructive/5 text-destructive">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mt-4">
            <a href="{{ route('auth.google') }}" class="btn btn-outline w-full">
                <svg aria-hidden="true" class="size-4" viewBox="0 0 48 48">
                    <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/>
                    <path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
                    <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/>
                    <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/>
                </svg>
                Login with Google
            </a>
        </div>

        <div class="my-5 flex items-center gap-3 text-sm text-muted-foreground">
            <span class="h-px flex-1 bg-border"></span> atau pakai email <span class="h-px flex-1 bg-border"></span>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="login-email" class="label">Email</label>
                <input id="login-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="input">
            </div>
            <div>
                <label for="login-password" class="label">Password</label>
                <input id="login-password" name="password" type="password" autocomplete="current-password" required class="input">
            </div>
            <button type="submit" class="btn btn-primary w-full">Masuk</button>
        </form>

        <p class="mt-4 text-xs text-muted-foreground">
            Dengan masuk, kamu menyetujui <a href="{{ route('privacy') }}" class="underline underline-offset-2 hover:text-foreground">kebijakan privasi</a> kami.
        </p>

        <details class="mt-5 border-t border-border pt-4" @if (old('name')) open @endif>
            <summary class="cursor-pointer list-none text-sm text-muted-foreground">
                Belum punya akun? <span class="font-medium text-primary hover:underline underline-offset-4">Daftar pakai email</span>
            </summary>

            <form method="POST" action="{{ route('register') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="register-name" class="label">Nama</label>
                    <input id="register-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required class="input">
                </div>
                <div>
                    <label for="register-email" class="label">Email</label>
                    <input id="register-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="input">
                </div>
                <div>
                    <label for="register-password" class="label">Password</label>
                    <input id="register-password" name="password" type="password" minlength="6" autocomplete="new-password" required class="input" aria-describedby="register-password-hint">
                    <p id="register-password-hint" class="mt-1.5 text-sm text-muted-foreground">Minimal 6 karakter.</p>
                </div>
                <button type="submit" class="btn btn-outline w-full">Buat akun</button>
            </form>
        </details>
    </aside>
</div>
@endsection
