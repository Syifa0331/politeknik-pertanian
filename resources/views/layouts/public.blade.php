<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Politeknik Pertanian Nusantara — Portal Resmi')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Politeknik Pertanian Nusantara: pendidikan vokasi agrikultur, berita kampus, dan katalog produk unit usaha kampus.')">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@600;700&amp;family=Source+Code+Pro:wght@500&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&amp;display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body text-on-surface antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-accent focus:px-gutter-md focus:py-2 focus:font-label focus:text-label-lg focus:text-on-accent">
        Lewati ke konten utama
    </a>

    <div class="flex min-h-screen flex-col">
        <x-public.topbar :site="$site" />
        <x-public.navbar :site="$site" />

        <main id="konten-utama" class="flex-1">
            @yield('content')
        </main>

        <x-public.footer :site="$site" :variant="$footerVariant ?? 'full'" />
    </div>

    @stack('scripts')
</body>
</html>
