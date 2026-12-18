<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-background text-foreground antialiased">
    <main class="flex flex-1 items-start justify-center px-4 py-10 sm:items-center sm:py-16">
        @yield('content')
    </main>

    <footer class="px-4 pb-8 text-center text-sm text-muted-foreground">
        Tugas Cloud Computing, dibuat oleh Alvaro Grevi Kumesan.
        <a href="{{ route('privacy') }}" class="underline decoration-border underline-offset-4 hover:text-foreground hover:decoration-foreground">Kebijakan privasi</a>
    </footer>
</body>
</html>
