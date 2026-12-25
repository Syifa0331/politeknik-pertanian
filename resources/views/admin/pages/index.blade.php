@extends('layouts.admin')

@section('title', 'Kelola Halaman')

@section('content')
    <x-admin.page-heading
        eyebrow="Konten Institusi"
        title="Kelola Halaman"
        description="Kelola halaman konten institusi. Halaman sistem Profil, Visi & Misi, dan Sambutan Direktur dipakai langsung oleh portal publik dan tidak dapat dihapus."
    />

    <div class="grid grid-cols-1 items-start gap-gutter-xl xl:grid-cols-12">
        <section class="flex flex-col gap-gutter-md xl:col-span-7" aria-label="Daftar Halaman">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-on-surface">Daftar Halaman</h2>
                <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center gap-gutter-xs rounded bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                    <span>Tambah Halaman</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.pages.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="page-search" class="sr-only">Cari halaman</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-on-surface-variant" aria-hidden="true">search</span>
                        <input id="page-search" name="q" type="search" value="{{ $q }}" placeholder="Cari judul, slug, atau isi halaman..." class="w-full rounded border border-outline bg-surface-container-lowest py-2.5 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                </div>
                <div class="flex items-center gap-gutter-sm">
                    <button type="submit" class="rounded bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">Cari</button>
                    @if ($q !== '')
                        <a href="{{ route('admin.pages.index') }}" class="rounded border border-outline-variant px-gutter-md py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Reset</a>
                    @endif
                </div>
            </form>

            <div class="hidden overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest md:block">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Halaman</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Jenis</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($pages as $page)
                            @php
                                $isSystem = in_array($page->slug, $systemSlugs, true);
                                $editUrl = match ($page->slug) {
                                    'sambutan-direktur' => route('admin.sambutan.edit'),
                                    'visi-misi' => route('admin.visi-misi.edit'),
                                    default => route('admin.pages.edit', $page),
                                };
                            @endphp
                            <tr>
                                <td class="px-gutter-md py-3">
                                    <p class="font-title text-title-md text-on-surface">{{ $page->title }}</p>
                                    <p class="font-mono text-mono-sm text-on-surface-variant">/{{ $page->slug }}</p>
                                    @if (filled($page->subtitle))
                                        <p class="mt-0.5 font-body text-[13px] leading-5 text-on-surface-variant">{{ $page->subtitle }}</p>
                                    @endif
                                </td>
                                <td class="px-gutter-md py-3">
                                    <span class="inline-flex rounded-full px-gutter-sm py-0.5 font-label text-label-sm {{ $isSystem ? 'bg-primary-container text-on-primary-container' : 'bg-secondary-container text-on-secondary-container' }}">{{ $isSystem ? 'Halaman Sistem' : 'Halaman Kustom' }}</span>
                                </td>
                                <td class="whitespace-nowrap px-gutter-md py-3 font-label text-label-sm">
                                    <a href="{{ $editUrl }}" class="mr-2 text-primary hover:underline">Ubah</a>
                                    @if (! $isSystem)
                                        <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="inline" onsubmit="return confirm('Hapus halaman ini? Tindakan ini tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-error hover:underline">Hapus</button>
                                        </form>
                                    @else
                                        <span class="font-body text-[13px] leading-5 text-on-surface-variant">Terkunci</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada halaman yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-gutter-sm md:hidden">
                @forelse ($pages as $page)
                    @php
                        $isSystem = in_array($page->slug, $systemSlugs, true);
                        $editUrl = match ($page->slug) {
                            'sambutan-direktur' => route('admin.sambutan.edit'),
                            'visi-misi' => route('admin.visi-misi.edit'),
                            default => route('admin.pages.edit', $page),
                        };
                    @endphp
                    <article class="flex flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-md">
                        <div class="flex items-start justify-between gap-gutter-sm">
                            <div class="min-w-0">
                                <p class="font-title text-title-md text-on-surface">{{ $page->title }}</p>
                                <p class="font-mono text-mono-sm text-on-surface-variant">/{{ $page->slug }}</p>
                            </div>
                            <span class="inline-flex shrink-0 rounded-full px-gutter-sm py-0.5 font-label text-label-sm {{ $isSystem ? 'bg-primary-container text-on-primary-container' : 'bg-secondary-container text-on-secondary-container' }}">{{ $isSystem ? 'Sistem' : 'Kustom' }}</span>
                        </div>
                        <div class="flex items-center gap-gutter-md border-t border-outline-variant/70 pt-gutter-sm font-label text-label-sm">
                            <a href="{{ $editUrl }}" class="text-primary hover:underline">Ubah</a>
                            @if (! $isSystem)
                                <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" onsubmit="return confirm('Hapus halaman ini? Tindakan ini tidak dapat dibatalkan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-error hover:underline">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                    <p class="rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada halaman yang cocok.</p>
                @endforelse
            </div>

            {{ $pages->links('components.public.pagination', ['noun' => 'halaman']) }}
        </section>

        <section class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg xl:col-span-5" aria-label="Formulir Tambah Halaman">
            <h2 class="font-title text-title-lg text-primary">Form Tambah Halaman</h2>

            <div class="rounded border border-outline-variant bg-surface-container-low p-gutter-md">
                <p class="font-label text-label-lg text-on-surface">Halaman sistem</p>
                <p class="mt-1 font-body text-[13px] leading-5 text-on-surface-variant">Sunting konten utama portal melalui pintasan berikut:</p>
                <div class="mt-gutter-sm flex flex-wrap gap-2">
                    <a href="{{ route('admin.sambutan.edit') }}" class="rounded border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-sm text-primary hover:bg-surface-container-low">Sambutan Direktur</a>
                    <a href="{{ route('admin.visi-misi.edit') }}" class="rounded border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-sm text-primary hover:bg-surface-container-low">Visi &amp; Misi</a>
                    @php($profilPage = \App\Models\Page::query()->where('slug', 'profil')->first())
                    @if ($profilPage)
                        <a href="{{ route('admin.pages.edit', $profilPage) }}" class="rounded border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-sm text-primary hover:bg-surface-container-low">Profil Institusi</a>
                    @endif
                </div>
            </div>

            <x-admin.form-errors />

            <form method="POST" action="{{ route('admin.pages.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
                @csrf
                <x-admin.input name="title" label="Judul Halaman" value="" required :maxlength="255" placeholder="Contoh: Panduan Akademik" />
                <x-admin.input name="subtitle" label="Subjudul" value="" :maxlength="255" placeholder="Subjudul atau eyebrow halaman (opsional)" />
                <x-admin.textarea name="content" label="Isi Halaman" value="" :rows="6" placeholder="Tulis isi halaman..." />
                <x-admin.image-field name="image" label="Gambar Halaman" :current="null" />
                <x-admin.input name="image_alt" label="Teks Alternatif Gambar" value="" :maxlength="255" placeholder="Deskripsi singkat isi gambar" />

                <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>Simpan Halaman</span>
                </button>
            </form>
        </section>
    </div>
@endsection
