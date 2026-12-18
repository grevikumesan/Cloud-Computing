<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tiket Konser')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-background text-foreground antialiased">
    <header class="border-b border-border bg-card">
        <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
            <a href="{{ route('tickets.create') }}" class="flex items-center gap-2 font-semibold tracking-tight">
                <svg aria-hidden="true" class="size-6 text-primary" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4V7Zm11 0v2h2V7h-2Zm0 4v2h2v-2h-2Zm0 4v2h2v-2h-2Z"/>
                </svg>
                Tiket Konser
            </a>

            @if ($user = session('supabase.user'))
                <div class="flex min-w-0 items-center gap-2">
                    <span class="hidden truncate text-sm text-muted-foreground sm:block">{{ $user['name'] ?: $user['email'] }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost">Keluar</button>
                    </form>
                </div>
            @endif
        </nav>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

</body>
</html>
