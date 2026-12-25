@extends('layouts.public')

@section('title', 'Fasilitas Kampus — Politeknik Pertanian Nusantara')
@section('meta_description', 'Fasilitas praktik dan unit usaha Politeknik Pertanian Nusantara: Smart Greenhouse, lahan praktik, unit pengolahan pangan, laboratorium, kandang ajar modern, dan kolam bioflok.')

@section('content')
    <x-public.page-header
        eyebrow="Sarana Praktik"
        title="Fasilitas Kampus & Unit Usaha"
        description="Fasilitas produksi aktif dan laboratorium berstandar industri yang dikelola bersama mahasiswa melalui Teaching Factory."
    />

    <section class="bg-surface py-gutter-xl lg:py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-lg px-gutter-md lg:px-page-margin">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm uppercase tracking-wider text-secondary">Teaching Factory</span>
                    <h2 class="font-headline text-headline-lg-mobile text-primary lg:text-headline-lg">Sarana Belajar dan Produksi</h2>
                </div>

                <p class="max-w-xl font-body text-body-md text-on-surface-variant text-pretty">
                    Seluruh fasilitas digunakan untuk praktik mahasiswa sekaligus memproduksi barang dan jasa yang bermanfaat bagi masyarakat.
                </p>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    <x-public.facility-card :facility="$facility" variant="full" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
