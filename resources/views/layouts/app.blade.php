<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Website học online FEA')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white font-sans text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-200">
    <x-public.header />

    <x-toast-container />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-public.footer />

    @if(request()->routeIs('learning-paths.*'))
        <x-learning-path.floating-ai :learning-path="$learningPath ?? null" />
    @endif

    @auth
        @if(auth()->user()->isStudent() || auth()->user()->isInstructor())
            <x-messenger.floating />
        @endif
    @endauth
    <x-session-invalidation-monitor />
</body>
</html>
