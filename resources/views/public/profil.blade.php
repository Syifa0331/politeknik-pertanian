@extends('layouts.public')

@section('title', 'Profil Institusi — Politeknik Pertanian Nusantara')
@section('meta_description', 'Profil, visi-misi, program studi, dan fasilitas Politeknik Pertanian Nusantara.')

@section('content')
    <x-public.page-header
        :eyebrow="$profile['eyebrow']"
        :title="$profile['title']"
        :description="$profile['description']"
    />

    {{-- Visi & Misi --}}
    <section class="border-b border-outline-variant bg-surface py-gutter-xl lg:py-section">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-gutter-xl px-gutter-md lg:grid-cols-12 lg:px-page-margin">
            <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-primary-container p-gutter-lg text-on-primary-container lg:col-span-5 lg:p-gutter-xl">
                <span class="font-label text-label-sm uppercase tracking-wider">{{ $profile['vision_label'] }}</span>

                <h2 class="font-headline text-headline-lg-mobile text-balance lg:text-headline-lg">{{ $profile['vision_title'] }}</h2>

                <p class="font-body text-body-md text-pretty">{{ $profile['vision_description'] }}</p>
            </div>

            <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg lg:col-span-7 lg:p-gutter-xl">
                <span class="font-label text-label-sm uppercase tracking-wider text-secondary">{{ $profile['mission_label'] }}</span>

                <h2 class="font-headline text-headline-md text-primary">{{ $profile['mission_title'] }}</h2>

                <ol class="flex flex-col gap-gutter-md divide-y divide-outline-variant">
                    @foreach ($profile['missions'] as $mission)
                        <li class="flex items-start gap-gutter-md {{ $loop->first ? '' : 'pt-gutter-md' }}">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-primary font-label text-label-sm text-on-primary tabular-nums">{{ $loop->iteration }}</span>
                            <p class="font-body text-body-md text-on-surface text-pretty">{{ $mission }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section class="border-b border-outline-variant bg-surface-container-low py-gutter-xl lg:py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-lg px-gutter-md lg:px-page-margin">
            <x-public.section-heading
                eyebrow="Akademik Vokasi"
                title="Program Studi & Kompetensi Lulusan"
                action-label="Lihat Semua Program Studi"
                :action-url="route('program-studi')"
            />

            <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-2">
                @foreach ($studyPrograms as $program)
                    <x-public.program-card :program="$program" variant="detail" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas Kampus --}}
    <section class="bg-surface py-gutter-xl lg:py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-lg px-gutter-md lg:px-page-margin">
            <x-public.section-heading
                eyebrow="Infrastruktur Praktik"
                title="Fasilitas Kampus & Unit Usaha"
                action-label="Lihat Semua Fasilitas"
                :action-url="route('fasilitas')"
            />

            <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-3">
                @foreach ($profileFacilities as $facility)
                    <x-public.facility-card :facility="$facility" variant="photo" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
