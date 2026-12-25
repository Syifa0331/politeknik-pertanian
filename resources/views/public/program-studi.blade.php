@extends('layouts.public')

@section('title', 'Program Studi — Politeknik Pertanian Nusantara')
@section('meta_description', 'Program studi vokasi Politeknik Pertanian Nusantara: Teknologi Produksi Tanaman, Agribisnis Pangan, Budidaya Ternak, dan Teknologi Akuakultur.')

@section('content')
    <x-public.page-header
        eyebrow="Akademik Vokasi"
        title="Program Studi Politeknik Pertanian Nusantara"
        description="Empat program studi vokasi yang memadukan 70% praktik lapangan dan 30% teori untuk menghasilkan lulusan siap kerja di sektor agrikultur."
    />

    <section class="bg-surface py-gutter-xl lg:py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-lg px-gutter-md lg:px-page-margin">
            <div class="flex flex-wrap items-center gap-gutter-sm font-body text-body-sm text-on-surface-variant">
                <span class="inline-flex items-center gap-gutter-xs rounded-full bg-surface-container-low px-3 py-1">
                    <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">school</span>
                    Jenjang D4 &amp; D3
                </span>
                <span class="inline-flex items-center gap-gutter-xs rounded-full bg-surface-container-low px-3 py-1">
                    <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">verified</span>
                    Akreditasi Unggul &amp; Baik Sekali
                </span>
                <span class="inline-flex items-center gap-gutter-xs rounded-full bg-surface-container-low px-3 py-1">
                    <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">agriculture</span>
                    Berbasis Teaching Factory
                </span>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-2">
                @foreach ($studyPrograms as $program)
                    <x-public.program-card :program="$program" variant="full" />
                @endforeach
            </div>

            <div class="flex flex-wrap items-center justify-between gap-gutter-md rounded-md border border-outline-variant bg-primary-container p-gutter-lg text-on-primary-container">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-md">Ingin mengenal kampus lebih dekat?</h2>
                    <p class="font-body text-body-md">Pelajari visi-misi, fasilitas praktik, dan unit usaha kampus melalui halaman profil institusi.</p>
                </div>

                <a href="{{ route('profil') }}" class="inline-flex items-center justify-center gap-gutter-sm rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                    <span>Lihat Profil Institusi</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
@endsection
