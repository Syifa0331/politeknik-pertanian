@extends('layouts.admin')

@php
    $formAction = $editing
        ? route('admin.testimonials.update', $editing)
        : route('admin.testimonials.store');
@endphp

@section('title', 'Testimoni')

@section('content')
    <x-admin.page-heading
        eyebrow="Konten Institusi"
        title="Kelola Testimoni"
        description="Kelola kutipan testimoni mahasiswa, orang tua, alumni, dan mitra yang tampil di beranda."
    />

    <div class="grid grid-cols-1 items-start gap-gutter-xl xl:grid-cols-12">
        <section class="flex flex-col gap-gutter-md xl:col-span-7" aria-label="Daftar Testimoni">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-on-surface">Daftar Testimoni</h2>
                <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center gap-gutter-xs rounded bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                    <span>Tambah Testimoni</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.testimonials.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="testimonial-search" class="sr-only">Cari testimoni</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-on-surface-variant" aria-hidden="true">search</span>
                        <input id="testimonial-search" name="q" type="search" value="{{ $q }}" placeholder="Cari nama, peran, atau kutipan..." class="w-full rounded border border-outline bg-surface-container-lowest py-2.5 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                </div>
                <div class="flex items-center gap-gutter-sm">
                    <button type="submit" class="rounded bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">Cari</button>
                    @if ($q !== '')
                        <a href="{{ route('admin.testimonials.index') }}" class="rounded border border-outline-variant px-gutter-md py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Reset</a>
                    @endif
                </div>
            </form>

            <div class="hidden overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest md:block">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Nama &amp; Peran</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Kutipan</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Urutan</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($testimonials as $testimonial)
                            <tr>
                                <td class="px-gutter-md py-3">
                                    <p class="font-title text-title-md text-on-surface">{{ $testimonial->name }}</p>
                                    <p class="font-body text-[13px] leading-5 text-on-surface-variant">{{ $testimonial->role }}</p>
                                </td>
                                <td class="max-w-xs px-gutter-md py-3 font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($testimonial->quote, 90) }}</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-on-surface tabular-nums">{{ $testimonial->sort_order }}</td>
                                <td class="whitespace-nowrap px-gutter-md py-3 font-label text-label-sm">
                                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="mr-2 text-primary hover:underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" class="inline" onsubmit="return confirm('Hapus testimoni ini? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-error hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada testimoni yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-gutter-sm md:hidden">
                @forelse ($testimonials as $testimonial)
                    <article class="flex flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-md">
                        <div>
                            <p class="font-title text-title-md text-on-surface">{{ $testimonial->name }}</p>
                            <p class="font-body text-[13px] leading-5 text-on-surface-variant">{{ $testimonial->role }} &bull; Urutan {{ $testimonial->sort_order }}</p>
                        </div>
                        <p class="font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($testimonial->quote, 140) }}</p>
                        <div class="flex items-center gap-gutter-md border-t border-outline-variant/70 pt-gutter-sm font-label text-label-sm">
                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="text-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Hapus testimoni ini? Tindakan ini tidak dapat dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error hover:underline">Hapus</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada testimoni yang cocok.</p>
                @endforelse
            </div>

            {{ $testimonials->links('components.public.pagination', ['noun' => 'testimoni']) }}
        </section>

        <section class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg xl:col-span-5" aria-label="Formulir Tambah atau Ubah Testimoni">
            <div class="flex items-start justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-primary">{{ $editing ? 'Form Edit Testimoni' : 'Form Tambah Testimoni' }}</h2>
                @if ($editing)
                    <a href="{{ route('admin.testimonials.create') }}" class="font-label text-label-sm text-primary hover:underline">Batalkan edit</a>
                @endif
            </div>

            <x-admin.form-errors />

            <form method="POST" action="{{ $formAction }}" class="flex flex-col gap-gutter-md">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <x-admin.textarea name="quote" label="Kutipan Testimoni" :value="$editing?->quote ?? ''" :rows="5" required placeholder="Tulis kutipan testimoni..." />
                <x-admin.input name="name" label="Nama" :value="$editing?->name ?? ''" required :maxlength="120" placeholder="Nama pemberi testimoni" />
                <x-admin.input name="role" label="Peran / Keterangan" :value="$editing?->role ?? ''" required :maxlength="150" placeholder="Contoh: Alumni D4 Agribisnis Pangan" />
                <x-admin.input name="sort_order" label="Urutan" type="number" :value="$editing?->sort_order ?? 0" min="0" step="1" />

                <div class="flex flex-col gap-gutter-sm sm:flex-row">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-gutter-sm rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                        <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Testimoni' }}</span>
                    </button>
                    @if ($editing)
                        <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant px-gutter-lg py-3 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Batal</a>
                    @endif
                </div>
            </form>
        </section>
    </div>
@endsection
