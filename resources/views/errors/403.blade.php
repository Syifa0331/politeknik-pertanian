@extends('layouts.auth')

@section('title', 'Akses Ditolak (403) — Politeknik Pertanian Nusantara')

@section('content')
    <main class="flex min-h-screen items-center justify-center px-gutter-md py-gutter-xl">
        <div class="flex w-full max-w-lg flex-col items-center gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg text-center sm:p-gutter-xl">
            <span class="flex h-16 w-16 items-center justify-center rounded-full bg-error-container text-error" aria-hidden="true">
                <span class="material-symbols-outlined text-[32px]">lock</span>
            </span>

            <div class="flex flex-col gap-gutter-xs">
                <p class="font-label text-label-sm uppercase tracking-[0.18em] text-error">Error 403</p>
                <h1 class="font-headline text-headline-lg-mobile text-on-surface sm:text-headline-lg">Akses Ditolak</h1>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                    {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}
                </p>
            </div>

            <p class="font-body text-body-sm text-on-surface-variant text-pretty">
                Jika Anda Editor, modul manajemen pengguna dan produk hanya dapat diakses oleh Admin. Silakan kembali ke dashboard untuk melanjutkan.
            </p>

            <div class="flex w-full flex-col gap-gutter-sm pt-gutter-xs sm:flex-row sm:justify-center">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center gap-gutter-xs rounded bg-primary px-gutter-lg py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                    <span>Kembali ke Dashboard</span>
                </a>
                <a href="{{ route('beranda') }}" class="inline-flex items-center justify-center gap-gutter-xs rounded border border-outline-variant px-gutter-lg py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                    <span>Ke Situs Publik</span>
                </a>
            </div>
        </div>
    </main>
@endsection
