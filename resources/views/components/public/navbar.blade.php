@props(['site'])

@php
    $isProfilGroup = request()->routeIs('profil', 'program-studi', 'fasilitas');
    $isBeritaGroup = request()->routeIs('berita.*');
    $isProdukGroup = request()->routeIs('produk.*');
    $isProdukDetail = request()->routeIs('produk.detail');

    $navItems = [
        ['label' => 'Beranda', 'url' => route('beranda'), 'active' => request()->routeIs('beranda')],
        ['label' => 'Profil', 'url' => route('profil'), 'active' => $isProfilGroup],
        ['label' => 'Berita', 'url' => route('berita.index'), 'active' => $isBeritaGroup],
        ['label' => 'Produk', 'url' => route('produk.index'), 'active' => $isProdukGroup],
    ];

    $mobileItems = [
        ['label' => 'Beranda', 'url' => route('beranda'), 'active' => request()->routeIs('beranda')],
        ['label' => 'Profil', 'url' => route('profil'), 'active' => request()->routeIs('profil')],
        ['label' => 'Program Studi', 'url' => route('program-studi'), 'active' => request()->routeIs('program-studi')],
        ['label' => 'Fasilitas', 'url' => route('fasilitas'), 'active' => request()->routeIs('fasilitas')],
        ['label' => 'Berita', 'url' => route('berita.index'), 'active' => $isBeritaGroup],
        ['label' => 'Produk', 'url' => route('produk.index'), 'active' => $isProdukGroup],
    ];
@endphp

<header
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    @resize.window="if (window.innerWidth >= 1024) open = false"
    class="sticky top-0 z-30 border-b border-on-nav-surface/15 bg-nav-surface text-on-nav-surface"
>
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-gutter-md px-gutter-md lg:px-page-margin">
        <a href="{{ route('beranda') }}" class="flex min-w-0 items-center gap-gutter-sm" aria-label="Politeknik Pertanian Nusantara — Beranda">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-accent text-on-accent">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">agriculture</span>
            </span>
            <span class="flex min-w-0 flex-col">
                <span class="truncate font-headline text-title-md leading-tight text-on-nav-surface">{{ $site['name'] }}</span>
                <span class="truncate font-body text-body-sm text-on-nav-surface/80">{{ $site['tagline'] }}</span>
            </span>
        </a>

        <nav class="hidden items-center gap-gutter-lg lg:flex" aria-label="Navigasi Utama">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['url'] }}"
                    class="whitespace-nowrap border-b-2 py-1 font-label text-label-lg transition-colors duration-150 {{ $item['active'] ? 'border-accent text-on-nav-surface' : 'border-transparent text-on-nav-surface/85 hover:text-accent' }}"
                    @if ($item['active']) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm">
            <a
                href="{{ route('produk.index') }}"
                class="hidden items-center justify-center gap-gutter-sm rounded bg-accent px-gutter-md py-2.5 font-label text-label-lg text-on-accent transition-colors duration-150 hover:bg-secondary-container sm:inline-flex"
                @if ($isProdukGroup && ! $isProdukDetail) aria-current="page" @endif
            >
                @if ($isProdukDetail)
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                @endif
                <span>{{ $isProdukDetail ? 'Kembali ke Katalog' : 'Katalog Produk' }}</span>
            </a>

            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-menu"
                aria-label="Buka menu navigasi"
                class="inline-flex h-10 w-10 items-center justify-center rounded border border-on-nav-surface/30 bg-nav-surface text-on-nav-surface transition-colors duration-150 hover:bg-on-nav-surface/10 lg:hidden"
            >
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    <div
        id="mobile-menu"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-surface-enter duration-[250ms]"
        x-transition:enter-start="-translate-y-2 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition ease-surface-exit duration-150"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="-translate-y-2 opacity-0"
        class="border-t border-on-nav-surface/15 bg-nav-surface px-gutter-md py-gutter-md lg:hidden"
    >
        <nav class="flex flex-col gap-gutter-sm" aria-label="Navigasi Mobile">
            @foreach ($mobileItems as $item)
                <a
                    href="{{ $item['url'] }}"
                    class="rounded px-gutter-sm py-2 font-label text-label-lg transition-colors duration-150 {{ $item['active'] ? 'bg-accent text-on-accent' : 'text-on-nav-surface hover:bg-on-nav-surface/10' }}"
                    @if ($item['active']) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach

            <div class="mt-gutter-xs flex items-center justify-between gap-gutter-sm border-t border-on-nav-surface/15 px-gutter-sm pt-gutter-md">
                <a href="{{ $site['links']['siakad'] }}" class="font-label text-label-lg text-on-nav-surface/85 transition-colors duration-150 hover:text-accent">SIAKAD</a>
                <a href="{{ $site['links']['pmb'] }}" class="font-label text-label-lg text-on-nav-surface/85 transition-colors duration-150 hover:text-accent">PMB Online</a>
                <a href="{{ $site['links']['admin'] }}" class="rounded bg-accent px-3 py-1.5 font-label text-label-sm text-on-accent transition-colors duration-150 hover:bg-secondary-container">Portal Admin</a>
            </div>
        </nav>
    </div>
</header>
