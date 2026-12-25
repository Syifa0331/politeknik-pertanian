<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>@yield('title', 'Portal Admin') — Politeknik Pertanian Nusantara</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@600;700&amp;family=Source+Code+Pro:wght@500&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&amp;display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body text-on-surface antialiased">
    <a href="#konten-admin" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-accent focus:px-gutter-md focus:py-2 focus:font-label focus:text-label-lg focus:text-on-accent">
        Lewati ke konten utama
    </a>

    <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen">
        {{-- Sidebar desktop --}}
        <aside class="fixed inset-y-0 left-0 z-30 hidden w-72 flex-col overflow-y-auto bg-nav-surface text-on-nav-surface lg:flex">
            @include('admin.partials.sidebar')
        </aside>

        {{-- Drawer sidebar mobile --}}
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 lg:hidden">
            <div
                class="absolute inset-0 bg-black/50"
                @click="sidebarOpen = false"
                aria-hidden="true"
            ></div>

            <aside
                id="admin-sidebar-mobile"
                role="dialog"
                aria-modal="true"
                aria-label="Navigasi Admin"
                x-transition:enter="transition ease-surface-enter duration-200"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-surface-exit duration-150"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="absolute inset-y-0 left-0 flex w-72 max-w-[85vw] flex-col overflow-y-auto bg-nav-surface text-on-nav-surface shadow-xl"
            >
                @include('admin.partials.sidebar')
            </aside>
        </div>

        <div class="flex min-h-screen flex-col lg:pl-72">
            {{-- Topbar mobile --}}
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-gutter-sm border-b border-outline-variant bg-surface-container-lowest px-gutter-md lg:hidden">
                <div class="flex min-w-0 items-center gap-gutter-sm">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        aria-controls="admin-sidebar-mobile"
                        :aria-expanded="sidebarOpen.toString()"
                        aria-label="Buka menu navigasi admin"
                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded border border-outline-variant text-on-surface transition-colors duration-150 hover:bg-surface-container-low"
                    >
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                    </button>

                    <span class="flex min-w-0 flex-col">
                        <span class="truncate font-headline text-title-md leading-tight text-on-surface">Portal Admin</span>
                        <span class="truncate font-body text-body-sm text-on-surface-variant">@yield('title', 'Dashboard')</span>
                    </span>
                </div>

                <a href="{{ route('admin.dashboard') }}" class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-primary text-on-primary" aria-label="Dashboard Portal Admin">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">agriculture</span>
                </a>
            </header>

            <main id="konten-admin" class="flex-1 px-gutter-md py-gutter-lg sm:px-gutter-lg lg:px-gutter-xl lg:py-gutter-xl">
                <div class="mx-auto flex w-full max-w-6xl flex-col gap-gutter-lg">
                    @if (session('status'))
                        <div class="flex items-start gap-gutter-sm rounded border border-success/30 bg-success-container px-gutter-md py-gutter-sm text-on-success-container" role="status">
                            <span class="material-symbols-outlined mt-0.5 text-title-md text-success" aria-hidden="true">check_circle</span>
                            <p class="font-body text-body-sm">{{ session('status') }}</p>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="flex items-start gap-gutter-sm rounded border border-error/30 bg-error-container px-gutter-md py-gutter-sm text-on-error-container" role="alert">
                            <span class="material-symbols-outlined mt-0.5 text-title-md text-error" aria-hidden="true">error</span>
                            <p class="font-body text-body-sm">{{ session('error') }}</p>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <footer class="border-t border-outline-variant/70 px-gutter-md py-gutter-md sm:px-gutter-lg lg:px-gutter-xl">
                <p class="mx-auto w-full max-w-6xl font-body text-body-sm text-on-surface-variant">&copy; 2026 Politeknik Pertanian Nusantara &bull; Portal Admin</p>
            </footer>
        </div>
    </div>
</body>
</html>
