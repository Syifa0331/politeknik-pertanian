@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php
        $user = auth()->user();
    @endphp

    <div class="flex flex-col gap-gutter-sm">
        <p class="font-label text-label-sm uppercase tracking-[0.16em] text-primary">Ringkasan Portal</p>
        <h1 class="font-headline text-headline-lg-mobile text-on-surface sm:text-headline-lg">Selamat datang, {{ $user->name }}</h1>
        <p class="max-w-2xl font-body text-body-md text-on-surface-variant text-pretty">
            Berikut ringkasan konten Portal Politeknik Pertanian Nusantara. Anda masuk sebagai
            <span class="font-label text-label-lg text-on-surface">{{ $user->role->label() }}</span>.
        </p>
    </div>

    <section aria-label="Statistik konten" class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($stats as $stat)
            <article class="flex flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <p class="font-label text-label-lg text-on-surface-variant">{{ $stat['label'] }}</p>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-primary-container text-on-primary-container">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $stat['icon'] }}</span>
                    </span>
                </div>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ number_format($stat['value'], 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-on-surface-variant">{{ $stat['description'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="grid grid-cols-1 gap-gutter-md lg:grid-cols-3">
        <div class="flex flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg lg:col-span-2">
            <h2 class="font-title text-title-lg text-on-surface">Hak Akses Anda</h2>

            @if ($user->isAdmin())
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                    Sebagai <strong class="font-label text-label-lg text-on-surface">Admin</strong>, Anda dapat mengelola seluruh modul portal: konten institusi, berita dan pengumuman, produk unit usaha, serta manajemen pengguna.
                </p>
            @else
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                    Sebagai <strong class="font-label text-label-lg text-on-surface">Editor</strong>, Anda dapat mengelola berita dan pengumuman. Modul lain seperti manajemen pengguna dan produk hanya dapat diakses oleh Admin.
                </p>
            @endif

            <div class="flex flex-wrap gap-gutter-sm pt-gutter-xs">
                <a href="{{ route('beranda') }}" class="inline-flex items-center gap-gutter-xs rounded border border-outline-variant px-gutter-md py-2 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                    <span>Lihat Situs Publik</span>
                </a>

                @if ($user->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-gutter-xs rounded bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">manage_accounts</span>
                        <span>Kelola Pengguna</span>
                    </a>
                @endif
            </div>
        </div>

        <div class="flex flex-col gap-gutter-sm rounded-md border border-outline-variant bg-primary-container p-gutter-lg text-on-primary-container">
            <span class="flex h-10 w-10 items-center justify-center rounded bg-primary text-on-primary" aria-hidden="true">
                <span class="material-symbols-outlined text-title-md">info</span>
            </span>
            <h2 class="font-title text-title-lg">Katalog Produk</h2>
            <p class="font-body text-body-md text-pretty">
                Produk unit usaha hanya ditampilkan di halaman publik jika berstatus terbit. Produk unggulan yang terbit tampil di beranda, maksimal empat produk.
            </p>
        </div>
    </section>
@endsection
