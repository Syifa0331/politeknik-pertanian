@extends('layouts.admin')

@php
    $formAction = $editing
        ? route('admin.hero-slides.update', $editing)
        : route('admin.hero-slides.store');
@endphp

@section('title', 'Hero Slide')

@section('content')
    <x-admin.page-heading
        eyebrow="Konten Institusi"
        title="Kelola Hero Slide Beranda"
        description="Atur slide sorotan utama yang tampil di bagian paling atas beranda. Slide aktif diurutkan berdasarkan nomor urut terkecil."
    />

    <div class="grid grid-cols-1 items-start gap-gutter-xl xl:grid-cols-12">
        <section class="flex flex-col gap-gutter-md xl:col-span-7" aria-label="Daftar Hero Slide">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-on-surface">Daftar Slide</h2>
                <a href="{{ route('admin.hero-slides.create') }}" class="inline-flex items-center gap-gutter-xs rounded bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                    <span>Tambah Slide</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.hero-slides.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="slide-search" class="sr-only">Cari hero slide</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-on-surface-variant" aria-hidden="true">search</span>
                        <input id="slide-search" name="q" type="search" value="{{ $q }}" placeholder="Cari judul atau eyebrow slide..." class="w-full rounded border border-outline bg-surface-container-lowest py-2.5 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                </div>
                <div class="flex items-center gap-gutter-sm">
                    <button type="submit" class="rounded bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">Cari</button>
                    @if ($q !== '')
                        <a href="{{ route('admin.hero-slides.index') }}" class="rounded border border-outline-variant px-gutter-md py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Reset</a>
                    @endif
                </div>
            </form>

            <div class="hidden overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest md:block">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Slide</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Urutan</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Status</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($slides as $slide)
                            <tr>
                                <td class="px-gutter-md py-3">
                                    <div class="flex items-center gap-gutter-sm">
                                        <img src="{{ $slide->image_url }}" alt="{{ $slide->image_alt ?? $slide->title }}" class="h-12 w-20 shrink-0 rounded border border-outline-variant object-cover" loading="lazy">
                                        <div class="min-w-0">
                                            <p class="font-title text-title-md text-on-surface">{{ $slide->title }}</p>
                                            <p class="font-body text-[13px] leading-5 text-on-surface-variant">{{ $slide->eyebrow ?: 'Tanpa eyebrow' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-on-surface tabular-nums">{{ $slide->sort_order }}</td>
                                <td class="px-gutter-md py-3">
                                    <span class="inline-flex rounded-full px-gutter-sm py-0.5 font-label text-label-sm {{ $slide->is_active ? 'bg-success-container text-on-success-container' : 'bg-surface-container text-on-surface-variant' }}">{{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="whitespace-nowrap px-gutter-md py-3 font-label text-label-sm">
                                    <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="mr-2 text-primary hover:underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" class="inline" onsubmit="return confirm('Hapus hero slide ini? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-error hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada hero slide yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-gutter-sm md:hidden">
                @forelse ($slides as $slide)
                    <article class="flex flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-md">
                        <div class="flex items-start gap-gutter-sm">
                            <img src="{{ $slide->image_url }}" alt="{{ $slide->image_alt ?? $slide->title }}" class="h-16 w-24 shrink-0 rounded border border-outline-variant object-cover" loading="lazy">
                            <div class="min-w-0 flex-1">
                                <p class="font-title text-title-md text-on-surface">{{ $slide->title }}</p>
                                <p class="font-body text-[13px] leading-5 text-on-surface-variant">{{ $slide->eyebrow ?: 'Tanpa eyebrow' }}</p>
                                <div class="mt-1 flex flex-wrap items-center gap-1">
                                    <span class="inline-flex rounded-full px-gutter-sm py-0.5 font-label text-label-sm {{ $slide->is_active ? 'bg-success-container text-on-success-container' : 'bg-surface-container text-on-surface-variant' }}">{{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    <span class="font-body text-[13px] leading-5 text-on-surface-variant">Urutan {{ $slide->sort_order }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-gutter-md border-t border-outline-variant/70 pt-gutter-sm font-label text-label-sm">
                            <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="text-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" onsubmit="return confirm('Hapus hero slide ini? Tindakan ini tidak dapat dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error hover:underline">Hapus</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada hero slide yang cocok.</p>
                @endforelse
            </div>

            {{ $slides->links('components.public.pagination', ['noun' => 'slide']) }}
        </section>

        <section class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg xl:col-span-5" aria-label="Formulir Tambah atau Ubah Hero Slide">
            <div class="flex items-start justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-primary">{{ $editing ? 'Form Edit Hero Slide' : 'Form Tambah Hero Slide' }}</h2>
                @if ($editing)
                    <a href="{{ route('admin.hero-slides.create') }}" class="font-label text-label-sm text-primary hover:underline">Batalkan edit</a>
                @endif
            </div>

            <x-admin.form-errors />

            <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <x-admin.image-field name="image" label="Gambar Slide" :current="$editing?->image_url" :required="! $editing" :removable="false" help="Format JPG, PNG, atau WebP. Maksimal 2 MB." />

                <x-admin.input name="eyebrow" label="Eyebrow" :value="$editing?->eyebrow ?? ''" :maxlength="255" placeholder="Contoh: Portal Resmi Kampus" />
                <x-admin.input name="title" label="Judul Slide" :value="$editing?->title ?? ''" required :maxlength="255" placeholder="Judul utama slide" />
                <x-admin.textarea name="description" label="Deskripsi" :value="$editing?->description ?? ''" :rows="3" placeholder="Kalimat pendukung singkat..." />
                <x-admin.input name="image_alt" label="Teks Alternatif Gambar" :value="$editing?->image_alt ?? ''" :maxlength="255" placeholder="Deskripsi singkat isi gambar" />

                <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                    <x-admin.input name="primary_cta_label" label="Label Tombol Utama" :value="$editing?->primary_cta_label ?? ''" :maxlength="80" placeholder="Lihat Katalog Produk" />
                    <x-admin.input name="primary_cta_url" label="URL Tombol Utama" :value="$editing?->primary_cta_url ?? ''" :placeholder="route('produk.index')" />
                </div>

                <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                    <x-admin.input name="secondary_cta_label" label="Label Tombol Kedua" :value="$editing?->secondary_cta_label ?? ''" :maxlength="80" placeholder="Profil & Program Studi" />
                    <x-admin.input name="secondary_cta_url" label="URL Tombol Kedua" :value="$editing?->secondary_cta_url ?? ''" :placeholder="route('profil')" />
                </div>

                <div class="grid grid-cols-1 items-start gap-gutter-md sm:grid-cols-2">
                    <x-admin.input name="sort_order" label="Urutan" type="number" :value="$editing?->sort_order ?? 0" min="0" step="1" />
                    <div class="pt-1 sm:pt-7">
                        <x-admin.checkbox name="is_active" label="Tampilkan slide di beranda" :checked="$editing?->is_active ?? true" />
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-sm sm:flex-row">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-gutter-sm rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                        <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Slide' }}</span>
                    </button>
                    @if ($editing)
                        <a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant px-gutter-lg py-3 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Batal</a>
                    @endif
                </div>
            </form>
        </section>
    </div>
@endsection
