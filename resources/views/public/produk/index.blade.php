@extends('layouts.public', ['footerVariant' => 'compact'])

@section('title', 'Katalog Produk Unit Usaha — Politeknik Pertanian Nusantara')
@section('meta_description', 'Katalog produk segar dan olahan pangan hasil unit usaha Politeknik Pertanian Nusantara. Pesan langsung melalui WhatsApp resmi.')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-gutter-xl lg:px-page-margin">
        {{-- Judul Halaman --}}
        <div class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-lg">
            <span class="font-label text-label-sm uppercase tracking-wider text-secondary">Unit Usaha Kampus</span>
            <h1 class="font-headline text-headline-lg-mobile text-primary lg:text-headline-lg">Katalog Produk Politeknik Pertanian Nusantara</h1>
            <p class="max-w-prose font-body text-body-md text-on-surface-variant">
                Produk segar dan olahan pangan hasil praktik mahasiswa serta unit usaha kampus. Pilih produk untuk melihat detail dan memesan langsung melalui WhatsApp.
            </p>
        </div>

        {{-- Pencarian & Filter Kategori --}}
        <section class="flex flex-col justify-between gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-md lg:flex-row lg:items-end lg:p-gutter-lg" aria-label="Pencarian dan Filter Kategori">
            <form method="GET" action="{{ route('produk.index') }}" role="search" class="flex w-full flex-col gap-gutter-xs lg:max-w-md">
                @if ($filters['kategori'] !== 'semua')
                    <input type="hidden" name="kategori" value="{{ $filters['kategori'] }}">
                @endif

                <label for="produk-search" class="font-label text-label-lg text-on-surface">Cari Produk</label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-on-surface-variant" aria-hidden="true">search</span>
                    <input
                        id="produk-search"
                        name="q"
                        type="search"
                        value="{{ $filters['q'] }}"
                        placeholder="Cari nama produk atau unit usaha..."
                        class="w-full rounded border border-outline bg-surface-container-lowest py-2.5 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                    >
                </div>
            </form>

            <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter Kategori Produk">
                @foreach ($categories as $value => $label)
                    <a
                        href="{{ route('produk.index', array_filter(['q' => $filters['q'], 'kategori' => $value !== 'semua' ? $value : null])) }}"
                        @if ($filters['kategori'] === $value) aria-current="true" @endif
                        class="rounded-full px-gutter-md py-2 font-label text-label-lg transition-colors duration-150 {{ $filters['kategori'] === $value ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low' }}"
                    >{{ $label }}</a>
                @endforeach
            </div>
        </section>

        {{-- Grid Produk --}}
        <section aria-label="Daftar Produk" class="flex flex-col gap-gutter-lg">
            @if ($products->isEmpty())
                <div class="flex flex-col items-center gap-gutter-sm rounded-md border border-dashed border-outline-variant bg-surface-container-low p-gutter-xl text-center">
                    <span class="material-symbols-outlined text-[48px] text-on-surface-variant" aria-hidden="true">search_off</span>
                    <p class="font-title text-title-md text-on-surface">Tidak ada produk yang cocok</p>
                    <p class="font-body text-body-md text-on-surface-variant">Tidak ada produk yang cocok dengan pencarian atau kategori tersebut.</p>
                    <a href="{{ route('produk.index') }}" class="mt-gutter-xs font-label text-label-lg text-primary hover:underline">Tampilkan semua produk</a>
                </div>
            @else
                <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($products as $product)
                        <x-public.product-card :product="$product" />
                    @endforeach
                </div>

                {{ $products->links('components.public.pagination', ['noun' => 'produk']) }}
            @endif
        </section>
    </div>
@endsection
