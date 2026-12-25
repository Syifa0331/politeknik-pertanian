@extends('layouts.admin')

@php
    $formAction = $editing
        ? route('admin.facilities.update', $editing)
        : route('admin.facilities.store');

    $specsValue = $editing ? implode("\n", $editing->specs ?? []) : '';
@endphp

@section('title', 'Fasilitas')

@section('content')
    <x-admin.page-heading
        eyebrow="Konten Institusi"
        title="Kelola Fasilitas Kampus"
        description="Kelola daftar fasilitas praktik dan unit usaha kampus yang tampil di halaman profil serta fasilitas."
    />

    <div class="grid grid-cols-1 items-start gap-gutter-xl xl:grid-cols-12">
        <section class="flex flex-col gap-gutter-md xl:col-span-7" aria-label="Daftar Fasilitas">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-on-surface">Daftar Fasilitas</h2>
                <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center gap-gutter-xs rounded bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                    <span>Tambah Fasilitas</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.facilities.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="facility-search" class="sr-only">Cari fasilitas</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-on-surface-variant" aria-hidden="true">search</span>
                        <input id="facility-search" name="q" type="search" value="{{ $q }}" placeholder="Cari nama, ringkasan, atau deskripsi fasilitas..." class="w-full rounded border border-outline bg-surface-container-lowest py-2.5 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                </div>
                <div class="flex items-center gap-gutter-sm">
                    <button type="submit" class="rounded bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">Cari</button>
                    @if ($q !== '')
                        <a href="{{ route('admin.facilities.index') }}" class="rounded border border-outline-variant px-gutter-md py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Reset</a>
                    @endif
                </div>
            </form>

            <div class="hidden overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest md:block">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Fasilitas</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Ringkasan</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Urutan</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($facilities as $facility)
                            <tr>
                                <td class="px-gutter-md py-3">
                                    <div class="flex items-center gap-gutter-sm">
                                        @if ($facility->image_url)
                                            <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="h-10 w-14 shrink-0 rounded border border-outline-variant object-cover" loading="lazy">
                                        @else
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded border border-outline-variant bg-primary-container text-on-primary-container" aria-hidden="true">
                                                <span class="material-symbols-outlined text-title-md">{{ $facility->icon ?: 'warehouse' }}</span>
                                            </span>
                                        @endif
                                        <p class="font-title text-title-md text-on-surface">{{ $facility->name }}</p>
                                    </div>
                                </td>
                                <td class="max-w-xs px-gutter-md py-3 font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($facility->summary ?? '—', 70) }}</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-on-surface tabular-nums">{{ $facility->sort_order }}</td>
                                <td class="whitespace-nowrap px-gutter-md py-3 font-label text-label-sm">
                                    <a href="{{ route('admin.facilities.edit', $facility) }}" class="mr-2 text-primary hover:underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" class="inline" onsubmit="return confirm('Hapus fasilitas ini? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-error hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada fasilitas yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-gutter-sm md:hidden">
                @forelse ($facilities as $facility)
                    <article class="flex flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-md">
                        <div class="flex items-start gap-gutter-sm">
                            @if ($facility->image_url)
                                <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="h-14 w-20 shrink-0 rounded border border-outline-variant object-cover" loading="lazy">
                            @else
                                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded border border-outline-variant bg-primary-container text-on-primary-container" aria-hidden="true">
                                    <span class="material-symbols-outlined text-title-lg">{{ $facility->icon ?: 'warehouse' }}</span>
                                </span>
                            @endif
                            <div class="min-w-0 flex-1">
                                <p class="font-title text-title-md text-on-surface">{{ $facility->name }}</p>
                                <p class="font-body text-[13px] leading-5 text-on-surface-variant">{{ \Illuminate\Support\Str::limit($facility->summary ?? '—', 90) }}</p>
                                <p class="font-body text-[13px] leading-5 text-on-surface-variant">Urutan {{ $facility->sort_order }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-gutter-md border-t border-outline-variant/70 pt-gutter-sm font-label text-label-sm">
                            <a href="{{ route('admin.facilities.edit', $facility) }}" class="text-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini? Tindakan ini tidak dapat dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error hover:underline">Hapus</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada fasilitas yang cocok.</p>
                @endforelse
            </div>

            {{ $facilities->links('components.public.pagination', ['noun' => 'fasilitas']) }}
        </section>

        <section class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg xl:col-span-5" aria-label="Formulir Tambah atau Ubah Fasilitas">
            <div class="flex items-start justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-primary">{{ $editing ? 'Form Edit Fasilitas' : 'Form Tambah Fasilitas' }}</h2>
                @if ($editing)
                    <a href="{{ route('admin.facilities.create') }}" class="font-label text-label-sm text-primary hover:underline">Batalkan edit</a>
                @endif
            </div>

            <x-admin.form-errors />

            <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <x-admin.image-field name="image" label="Foto Fasilitas" :current="$editing?->image_url" help="Opsional. Format JPG, PNG, atau WebP. Maksimal 2 MB." />

                <x-admin.input name="name" label="Nama Fasilitas" :value="$editing?->name ?? ''" required :maxlength="150" placeholder="Contoh: Smart Greenhouse" />

                <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                    <x-admin.input name="icon" label="Ikon (Material Symbols)" :value="$editing?->icon ?? ''" :maxlength="50" placeholder="warehouse" help="Nama ikon Material Symbols, mis. science, water_drop." />
                    <x-admin.input name="sort_order" label="Urutan" type="number" :value="$editing?->sort_order ?? 0" min="0" step="1" />
                </div>

                <x-admin.input name="summary" label="Ringkasan" :value="$editing?->summary ?? ''" :maxlength="255" placeholder="Ringkasan singkat fasilitas" />
                <x-admin.textarea name="description" label="Deskripsi" :value="$editing?->description ?? ''" :rows="4" required placeholder="Deskripsi lengkap fasilitas..." />
                <x-admin.textarea name="specs" label="Spesifikasi" :value="$specsValue" :rows="4" placeholder="Satu spesifikasi per baris..." help="Tulis satu poin spesifikasi pada setiap baris." />

                <div class="flex flex-col gap-gutter-sm sm:flex-row">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-gutter-sm rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                        <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</span>
                    </button>
                    @if ($editing)
                        <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant px-gutter-lg py-3 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Batal</a>
                    @endif
                </div>
            </form>
        </section>
    </div>
@endsection
