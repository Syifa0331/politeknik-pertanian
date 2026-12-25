@extends('layouts.public', ['footerVariant' => 'compact'])

@section('title', $post['title'].' — Politeknik Pertanian Nusantara')
@section('meta_description', $post['excerpt'])

@section('content')
    <div class="mx-auto max-w-4xl px-gutter-md py-gutter-xl lg:px-page-margin">
        <nav aria-label="Breadcrumb" class="mb-gutter-md flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-on-surface-variant">
            <a href="{{ route('beranda') }}" class="transition-colors duration-150 hover:text-primary">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('berita.index') }}" class="transition-colors duration-150 hover:text-primary">Berita &amp; Pengumuman</a>
            <span aria-hidden="true">/</span>
            <span class="text-on-surface" aria-current="page">{{ $post['title'] }}</span>
        </nav>

        <article class="overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest">
            @if (! empty($post['image']))
                <img src="{{ asset($post['image']) }}" alt="{{ $post['image_alt'] ?? $post['title'] }}" class="h-64 w-full border-b border-outline-variant object-cover sm:h-80 lg:h-96">
            @else
                <div class="flex h-48 w-full items-center justify-center border-b border-outline-variant bg-primary-container text-on-primary-container lg:h-64">
                    <span class="material-symbols-outlined text-[56px]" aria-hidden="true">newspaper</span>
                </div>
            @endif

            <div class="flex flex-col gap-gutter-md p-gutter-lg lg:p-gutter-xl">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="rounded-full bg-primary-container px-gutter-sm py-1 font-label text-label-sm text-on-primary-container">{{ $post['category'] }}</span>
                    <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $post['published_label'] }} &bull; Oleh {{ $post['author'] }}</span>
                </div>

                <h1 class="font-headline text-headline-lg-mobile text-primary text-balance lg:text-headline-lg">{{ $post['title'] }}</h1>

                <div class="flex max-w-prose flex-col gap-gutter-md font-body text-body-lg text-on-surface text-pretty">
                    @foreach ($post['body'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="border-t border-outline-variant pt-gutter-md">
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Daftar Berita</span>
                    </a>
                </div>
            </div>
        </article>

        @if (! empty($relatedPosts))
            <section class="mt-gutter-xl flex flex-col gap-gutter-lg" aria-label="Berita lainnya">
                <x-public.section-heading eyebrow="Baca Juga" title="Berita Lainnya" :bordered="true" />

                <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-3">
                    @foreach ($relatedPosts as $related)
                        <x-public.news-card :post="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
