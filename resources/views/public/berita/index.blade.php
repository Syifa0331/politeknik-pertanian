@extends('layouts.public', ['footerVariant' => 'compact'])

@section('title', 'Berita & Pengumuman — Politeknik Pertanian Nusantara')
@section('meta_description', 'Daftar berita dan pengumuman resmi Politeknik Pertanian Nusantara.')

@section('content')
    @php
        $jenisOptions = [
            'semua' => 'Semua',
            'berita' => 'Berita',
            'pengumuman' => 'Pengumuman',
        ];
    @endphp

    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-gutter-xl px-gutter-md py-gutter-xl lg:grid-cols-12 lg:px-page-margin">
        {{-- Daftar Berita & Pengumuman --}}
        <section id="daftar-berita" class="flex scroll-mt-28 flex-col gap-gutter-md lg:col-span-5" aria-label="Daftar Berita dan Pengumuman">
            <div class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-md">
                <span class="font-label text-label-sm uppercase tracking-wider text-secondary">Warta Institusi</span>
                <h1 class="font-headline text-headline-lg-mobile text-primary lg:text-headline-lg">Berita &amp; Pengumuman</h1>
            </div>

            <form method="GET" action="{{ route('berita.index') }}" role="search" class="flex flex-col gap-gutter-sm">
                @if ($filters['jenis'] !== 'semua')
                    <input type="hidden" name="jenis" value="{{ $filters['jenis'] }}">
                @endif

                <label for="berita-search" class="sr-only">Cari berita atau pengumuman</label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-on-surface-variant" aria-hidden="true">search</span>
                    <input
                        id="berita-search"
                        name="q"
                        type="search"
                        value="{{ $filters['q'] }}"
                        placeholder="Cari berita atau pengumuman..."
                        class="w-full rounded border border-outline bg-surface-container-lowest py-2.5 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                    >
                </div>
            </form>

            <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter jenis konten">
                @foreach ($jenisOptions as $value => $label)
                    <a
                        href="{{ route('berita.index', array_filter(['q' => $filters['q'], 'jenis' => $value !== 'semua' ? $value : null])) }}"
                        @if ($filters['jenis'] === $value) aria-current="true" @endif
                        class="rounded-full px-gutter-md py-2 font-label text-label-lg transition-colors duration-150 {{ $filters['jenis'] === $value ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low' }}"
                    >{{ $label }}</a>
                @endforeach
            </div>

            @if ($posts->isEmpty())
                <div class="flex flex-col gap-gutter-xs rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg text-center">
                    <p class="font-title text-title-md text-on-surface">Tidak ada berita yang cocok</p>
                    <p class="font-body text-body-sm text-on-surface-variant">Coba kata kunci lain atau pilih jenis konten yang berbeda.</p>
                </div>
            @else
                <div class="flex flex-col gap-gutter-md">
                    @foreach ($posts as $post)
                        @php($isActive = $selectedPost !== null && $selectedPost['slug'] === $post['slug'])

                        <a
                            href="{{ route('berita.index', array_filter(['q' => $filters['q'], 'jenis' => $filters['jenis'] !== 'semua' ? $filters['jenis'] : null, 'page' => $posts->currentPage() > 1 ? $posts->currentPage() : null, 'berita' => $post['slug']])) }}#detail-berita"
                            @if ($isActive) aria-current="true" @endif
                            class="flex flex-col gap-gutter-xs rounded-md border-2 p-gutter-md transition-colors duration-150 {{ $isActive ? 'border-primary bg-surface-container-lowest' : 'border-outline-variant bg-surface-container-lowest hover:border-primary' }}"
                        >
                            <span class="font-label text-label-sm tabular-nums {{ $isActive ? 'text-secondary' : 'text-on-surface-variant' }}">
                                {{ $post['published_label'] }} &bull; {{ $post['category'] }}
                            </span>
                            <h2 class="font-title text-title-md text-on-surface">{{ $post['title'] }}</h2>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $post['excerpt'] }}</p>
                        </a>
                    @endforeach
                </div>

                {{ $posts->links('components.public.pagination', ['noun' => 'artikel']) }}
            @endif
        </section>

        {{-- Panel Detail Berita --}}
        <section id="detail-berita" class="scroll-mt-28 lg:col-span-7" aria-label="Detail Berita">
            @if ($selectedPost)
                <article class="flex flex-col self-start overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest">
                    @if (! empty($selectedPost['image']))
                        <img src="{{ asset($selectedPost['image']) }}" alt="{{ $selectedPost['image_alt'] ?? $selectedPost['title'] }}" class="h-64 w-full border-b border-outline-variant object-cover sm:h-80">
                    @else
                        <div class="flex h-48 w-full items-center justify-center border-b border-outline-variant bg-primary-container text-on-primary-container">
                            <span class="material-symbols-outlined text-[56px]" aria-hidden="true">newspaper</span>
                        </div>
                    @endif

                    <div class="flex flex-col gap-gutter-md p-gutter-lg lg:p-gutter-xl">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="rounded-full bg-primary-container px-gutter-sm py-1 font-label text-label-sm text-on-primary-container">{{ $selectedPost['category'] }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $selectedPost['published_label'] }} &bull; Oleh {{ $selectedPost['author'] }}</span>
                        </div>

                        <h2 class="font-headline text-headline-lg-mobile text-primary text-balance lg:text-headline-lg">{{ $selectedPost['title'] }}</h2>

                        <div class="flex max-w-prose flex-col gap-gutter-md font-body text-body-lg text-on-surface text-pretty">
                            @foreach ($selectedPost['body'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-gutter-md border-t border-outline-variant pt-gutter-md">
                            <a href="{{ route('berita.detail', $selectedPost['slug']) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:underline">
                                <span>Buka halaman detail</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>

                            <a href="#daftar-berita" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-on-surface-variant hover:text-primary lg:hidden">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_upward</span>
                                <span>Kembali ke daftar</span>
                            </a>
                        </div>
                    </div>
                </article>
            @else
                <div class="flex min-h-64 items-center justify-center rounded-md border border-dashed border-outline-variant bg-surface-container-low p-gutter-lg text-center">
                    <p class="font-body text-body-md text-on-surface-variant">Pilih berita di daftar untuk membaca selengkapnya.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
