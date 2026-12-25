@extends('layouts.public', ['footerVariant' => 'compact'])

@section('title', $product['name'].' — Katalog Produk Politeknik Pertanian Nusantara')
@section('meta_description', 'Detail produk '.$product['name'].' dari '.$product['business_unit'].' Politeknik Pertanian Nusantara. Pesan langsung via WhatsApp.')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-lg px-gutter-md py-gutter-xl lg:px-page-margin">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-on-surface-variant">
            <a href="{{ route('beranda') }}" class="transition-colors duration-150 hover:text-primary">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('produk.index') }}" class="transition-colors duration-150 hover:text-primary">Katalog Produk</a>
            <span aria-hidden="true">/</span>
            <span class="text-on-surface" aria-current="page">{{ $product['name'] }}</span>
        </nav>

        <div class="grid grid-cols-1 gap-gutter-xl lg:grid-cols-12">
            {{-- Foto Produk --}}
            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest">
                    @if (! empty($product['image']))
                        <img src="{{ asset($product['image']) }}" alt="{{ $product['image_alt'] ?? $product['name'] }}" class="h-72 w-full object-cover sm:h-96 lg:h-[460px]">
                    @else
                        <div class="flex h-72 w-full items-center justify-center bg-surface-container text-on-surface-variant sm:h-96 lg:h-[460px]">
                            <span class="material-symbols-outlined text-[64px]" aria-hidden="true">inventory_2</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Informasi Produk --}}
            <div class="lg:col-span-6">
                <article class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg lg:p-gutter-xl">
                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                        <span class="rounded-full bg-secondary-container px-gutter-sm py-1 font-label text-label-sm text-on-secondary-container">{{ $product['category_label'] }}</span>
                        <span class="rounded-full px-gutter-sm py-1 font-label text-label-sm {{ $product['availability'] === 'tersedia' ? 'bg-success-container text-on-success-container' : 'bg-error-container text-on-error-container' }}">
                            {{ $product['availability_label'] }}
                        </span>
                    </div>

                    <div class="flex flex-col gap-gutter-xs">
                        <h1 class="font-headline text-headline-lg-mobile text-primary lg:text-headline-lg">{{ $product['name'] }}</h1>
                        <p class="font-body text-body-md text-on-surface">Dikelola oleh: <strong class="font-semibold">{{ $product['business_unit'] }}</strong></p>
                    </div>

                    <div class="grid grid-cols-1 gap-gutter-md rounded border border-outline-variant bg-surface-container-low p-gutter-md sm:grid-cols-2">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-on-surface-variant">Harga</span>
                            <span class="font-headline text-headline-md text-primary tabular-nums">{{ $product['price_label'] }}</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-on-surface-variant">Satuan</span>
                            <span class="font-title text-title-md text-on-surface">{{ $product['unit_label'] }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-gutter-xs">
                        <h2 class="font-title text-title-lg text-on-surface">Deskripsi Produk</h2>
                        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $product['description'] }}</p>
                    </div>

                    <div class="grid grid-cols-1 gap-gutter-md border-t border-outline-variant pt-gutter-md sm:grid-cols-2">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-on-surface-variant">Ketersediaan</span>
                            <span class="font-title text-title-md {{ $product['availability'] === 'tersedia' ? 'text-success' : 'text-error' }}">{{ $product['availability_label'] }}</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-on-surface-variant">Pengambilan / Kirim</span>
                            <span class="font-title text-title-md text-on-surface">Gerai Kampus atau Kurir Lokal</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-gutter-sm pt-gutter-xs">
                        <a
                            href="{{ $product['whatsapp_url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex w-full items-center justify-center gap-gutter-sm rounded bg-success px-gutter-lg py-3 font-label text-label-lg text-on-success transition-colors duration-150 hover:bg-on-success-container"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
                            <span>Pesan via WhatsApp</span>
                        </a>

                        <p class="text-center font-body text-body-sm text-on-surface-variant text-pretty">
                            Pemesanan dan konfirmasi ketersediaan dilakukan langsung dengan admin unit usaha melalui WhatsApp.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </div>
@endsection
