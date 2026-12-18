@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-8">
    <header class="mb-6">
        <h1 class="text-2xl font-semibold text-slate-900">Masuk</h1>
        <p class="mt-1 text-sm text-slate-500">Login dulu untuk memesan tiket dan melihat tiketmu secara live.</p>
    </header>

    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ $errors->first() }}
        </div>
    @endif

    <a href="{{ route('auth.google') }}"
        class="flex w-full items-center justify-center gap-3 rounded-lg border border-slate-300 bg-white px-4 py-3 font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 48 48">
            <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/>
            <path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
            <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/>
            <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/>
        </svg>
        Login with Google
    </a>

    <div class="my-6 flex items-center gap-3 text-xs uppercase tracking-wide text-slate-400">
        <span class="h-px flex-1 bg-slate-200"></span> atau pakai email <span class="h-px flex-1 bg-slate-200"></span>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf
        <div>
            <label for="login-email" class="mb-1 block text-sm font-medium">Email</label>
            <input id="login-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label for="login-password" class="mb-1 block text-sm font-medium">Password</label>
            <input id="login-password" name="password" type="password" autocomplete="current-password" required
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <button type="submit"
            class="w-full rounded-lg bg-indigo-600 px-4 py-3 font-medium text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Login
        </button>
    </form>

    <details class="mt-6 text-sm" @if (old('name')) open @endif>
        <summary class="cursor-pointer font-medium text-indigo-600 hover:text-indigo-700">Belum punya akun? Daftar dengan email</summary>

        <form method="POST" action="{{ route('register') }}" class="mt-4 space-y-4">
            @csrf
            <div>
                <label for="register-name" class="mb-1 block text-sm font-medium">Nama</label>
                <input id="register-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label for="register-email" class="mb-1 block text-sm font-medium">Email</label>
                <input id="register-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label for="register-password" class="mb-1 block text-sm font-medium">Password <span class="font-normal text-slate-500">(min. 6 karakter)</span></label>
                <input id="register-password" name="password" type="password" minlength="6" autocomplete="new-password" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <button type="submit"
                class="w-full rounded-lg border border-indigo-600 px-4 py-3 font-medium text-indigo-700 transition hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Daftar
            </button>
        </form>
    </details>
</div>
@endsection
