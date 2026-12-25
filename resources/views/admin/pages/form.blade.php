@extends('layouts.admin')

@php
    $meta = is_array($page->meta) ? $page->meta : [];
    $isSambutan = $page->slug === 'sambutan-direktur';
    $isVisiMisi = $page->slug === 'visi-misi';
    $isProfil = $page->slug === 'profil';

    $eyebrow = $isSambutan ? 'Sambutan Direktur' : ($isVisiMisi ? 'Visi & Misi' : 'Halaman');
    $heading = $isSambutan ? 'Sunting Sambutan Direktur' : ($isVisiMisi ? 'Sunting Visi & Misi' : 'Sunting '.$page->title);
    $description = $isSambutan
        ? 'Perbarui kutipan sambutan, nama, jabatan, dan foto direktur yang tampil di beranda.'
        : ($isVisiMisi
            ? 'Perbarui rumusan visi dan daftar misi institusi yang tampil di halaman profil.'
            : 'Perbarui judul, deskripsi, dan konten halaman yang tampil di portal publik.');

    $formAction = match ($page->slug) {
        'sambutan-direktur' => route('admin.sambutan.update'),
        'visi-misi' => route('admin.visi-misi.update'),
        default => route('admin.pages.update', $page),
    };

    $missionsValue = old('missions');
    if ($missionsValue === null) {
        $missions = $meta['missions'] ?? [];
        $missionsValue = is_array($missions) ? implode("\n", $missions) : (string) $missions;
    }
@endphp

@section('title', $heading)

@section('content')
    <x-admin.page-heading :eyebrow="$eyebrow" :title="$heading" :description="$description" />

    <div class="max-w-3xl">
        <a href="{{ route('admin.pages.index') }}" class="mb-gutter-md inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:underline">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Halaman</span>
        </a>

        <section class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg lg:p-gutter-xl" aria-label="{{ $heading }}">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-primary">{{ $heading }}</h2>
                <span class="font-mono text-mono-sm text-on-surface-variant">/{{ $page->slug }}</span>
            </div>

            <x-admin.form-errors />

            <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
                @csrf
                @method('PUT')

                @if ($isSambutan)
                    <x-admin.input name="eyebrow" label="Eyebrow" :value="data_get($meta, 'eyebrow', 'Sambutan Direktur')" :maxlength="255" help="Label kecil di atas judul sambutan." />
                    <x-admin.input name="title" label="Judul Sambutan" :value="$page->title" required :maxlength="255" />
                    <x-admin.textarea name="content" label="Isi Sambutan" :value="$page->content ?? ''" :rows="7" required placeholder="Tulis kutipan sambutan direktur..." />

                    <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                        <x-admin.input name="name" label="Nama Direktur" :value="data_get($meta, 'name', '')" required :maxlength="255" />
                        <x-admin.input name="role" label="Jabatan" :value="data_get($meta, 'role', '')" required :maxlength="255" placeholder="Direktur Politeknik Pertanian Nusantara" />
                    </div>

                    <x-admin.image-field name="image" label="Foto Direktur" :current="$page->image_url" />
                    <x-admin.input name="image_alt" label="Teks Alternatif Foto" :value="data_get($meta, 'image_alt', '')" :maxlength="255" />
                @elseif ($isVisiMisi)
                    <x-admin.input name="title" label="Judul Halaman" :value="$page->title" required :maxlength="255" />
                    <x-admin.input name="vision_label" label="Label Visi" :value="data_get($meta, 'vision_label', 'Visi')" :maxlength="255" />
                    <x-admin.input name="vision_title" label="Judul Visi" :value="data_get($meta, 'vision_title', '')" required :maxlength="255" placeholder="Contoh: Visi Institusi 2035" />
                    <x-admin.textarea name="vision_description" label="Deskripsi Visi" :value="data_get($meta, 'vision_description', $page->content ?? '')" :rows="4" required />

                    <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                        <x-admin.input name="mission_label" label="Label Misi" :value="data_get($meta, 'mission_label', 'Misi')" :maxlength="255" />
                        <x-admin.input name="mission_title" label="Judul Misi" :value="data_get($meta, 'mission_title', '')" :maxlength="255" placeholder="Contoh: Empat Pilar Pengabdian & Pendidikan" />
                    </div>
                    <x-admin.textarea name="missions" label="Daftar Misi" :value="$missionsValue" :rows="7" required placeholder="Satu poin misi per baris..." help="Tulis satu poin misi pada setiap baris." />
                @elseif ($isProfil)
                    <x-admin.input name="title" label="Judul Halaman" :value="$page->title" required :maxlength="255" />
                    <x-admin.input name="eyebrow" label="Eyebrow" :value="data_get($meta, 'eyebrow', $page->subtitle ?? '')" :maxlength="255" placeholder="Tentang Institusi" />
                    <x-admin.textarea name="description" label="Deskripsi Profil" :value="data_get($meta, 'description', $page->content ?? '')" :rows="6" placeholder="Tulis profil singkat institusi..." />

                    <x-admin.image-field name="image" label="Gambar Halaman" :current="$page->image_url" />
                    <x-admin.input name="image_alt" label="Teks Alternatif Gambar" :value="data_get($meta, 'image_alt', '')" :maxlength="255" />
                @else
                    <x-admin.input name="title" label="Judul Halaman" :value="$page->title" required :maxlength="255" />
                    <x-admin.input name="subtitle" label="Subjudul" :value="$page->subtitle ?? ''" :maxlength="255" />
                    <x-admin.textarea name="content" label="Isi Halaman" :value="$page->content ?? ''" :rows="8" placeholder="Tulis isi halaman..." />
                    <x-admin.image-field name="image" label="Gambar Halaman" :current="$page->image_url" />
                    <x-admin.input name="image_alt" label="Teks Alternatif Gambar" :value="data_get($meta, 'image_alt', '')" :maxlength="255" />
                @endif

                <div class="flex flex-col gap-gutter-sm sm:flex-row">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-gutter-sm rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                        <span>Simpan Perubahan</span>
                    </button>
                    <a href="{{ route('admin.pages.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant px-gutter-lg py-3 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Batal</a>
                </div>
            </form>
        </section>
    </div>
@endsection
