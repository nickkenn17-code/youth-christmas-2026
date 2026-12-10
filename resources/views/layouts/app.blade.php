<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('event.title').' — '.config('event.subtitle'))</title>
    <meta name="description" content="{{ config('event.title') }} — {{ config('event.tagline') }}. {{ config('event.date_label') }} · {{ config('event.time_start') }}.">
    <meta name="theme-color" content="#320811">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ config('event.title') }} — {{ config('event.subtitle') }}">
    <meta property="og:description" content="A Christmas premiere for the King. Worship, drama, dinner, and wonder.">
    <meta property="og:locale" content="id_ID">

    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' fill='%23320811'/%3E%3Crect x='3.5' y='3.5' width='57' height='57' fill='none' stroke='%23CFA04C' stroke-width='1'/%3E%3Ctext x='32' y='45' font-family='Georgia,serif' font-size='36' fill='%23CFA04C' text-anchor='middle'%3EG%3C/text%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <script>
        // Enables progressive-enhancement styles (scroll reveals, etc.).
        document.documentElement.classList.add('js');
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:bg-gold-500 focus:px-4 focus:py-2 focus:font-mono focus:text-[10px] focus:uppercase focus:tracking-[0.2em] focus:text-velvet-950">
        Lewati ke konten
    </a>

    {{-- Fixed film grain across the viewport: cotton paper, not flat pixels. --}}
    <div class="grain-overlay" aria-hidden="true"></div>

    {{-- The invitation lives inside a centered, mobile-first "stage". --}}
    <div class="app-shell relative mx-auto min-h-[100dvh] w-full max-w-md overflow-x-clip">
        <main id="main">
            @yield('content')
        </main>
    </div>

    @stack('scripts')

    {{-- Alpine.js via CDN, loaded after the component registrations. --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
