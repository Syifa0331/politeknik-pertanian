@extends('layouts.admin')

@php
    $formAction = $editing
        ? route('admin.study-programs.update', $editing)
        : route('admin.study-programs.store');

    $competenciesValue = $editing ? implode("\n", $editing->competencies ?? []) : '';
@endphp

@section('title', 'Program Studi')

@section('content')
    <x-admin.page-heading
        eyebrow="Konten Institusi"
        title="Kelola Program Studi"
        description="Kelola daftar program studi, jenjang, akreditasi, deskripsi, dan kompetensi lulusan yang tampil di halaman profil serta program studi."
    />

    <div class="grid grid-cols-1 items-start gap-gutter-xl xl:grid-cols-12">
        <section class="flex flex-col gap-gutter-md xl:col-span-7" aria-label="Daftar Program Studi">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-on-surface">Daftar Program Studi</h2>
                <a href="{{ route('admin.study-programs.create') }}" class="inline-flex items-center gap-gutter-xs rounded bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                    <span>Tambah Prodi</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.study-programs.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="program-search" class="sr-only">Cari program studi</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-on-surface-variant" aria-hidden="true">search</span>
                        <input id="program-search" name="q" type="search" value="{{ $q }}" placeholder="Cari nama, jenjang, atau akreditasi..." class="w-full rounded border border-outline bg-surface-container-lowest py-2.5 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                </div>
                <div class="flex items-center gap-gutter-sm">
                    <button type="submit" class="rounded bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">Cari</button>
                    @if ($q !== '')
                        <a href="{{ route('admin.study-programs.index') }}" class="rounded border border-outline-variant px-gutter-md py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Reset</a>
                    @endif
                </div>
            </form>

            <div class="hidden overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest md:block">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Program Studi</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Jenjang</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Akreditasi</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Urutan</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($programs as $program)
                            <tr>
                                <td class="px-gutter-md py-3">
                                    <div class="flex items-center gap-gutter-sm">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-primary-container text-on-primary-container" aria-hidden="true">
                                            <span class="material-symbols-outlined text-title-md">{{ $program->icon ?: 'school' }}</span>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-title text-title-md text-on-surface">{{ $program->name }}</p>
                                            <p class="font-mono text-mono-sm text-on-surface-variant">{{ $program->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-3 font-label text-label-sm text-on-surface">{{ $program->degree }}</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-on-surface-variant">{{ $program->accreditation }}</td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-on-surface tabular-nums">{{ $program->sort_order }}</td>
                                <td class="whitespace-nowrap px-gutter-md py-3 font-label text-label-sm">
                                    <a href="{{ route('admin.study-programs.edit', $program) }}" class="mr-2 text-primary hover:underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.study-programs.destroy', $program) }}" class="inline" onsubmit="return confirm('Hapus program studi ini? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-error hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada program studi yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-gutter-sm md:hidden">
                @forelse ($programs as $program)
                    <article class="flex flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-md">
                        <div class="flex items-start justify-between gap-gutter-sm">
                            <div class="min-w-0">
                                <p class="font-title text-title-md text-on-surface">{{ $program->name }}</p>
                                <p class="font-body text-[13px] leading-5 text-on-surface-variant">{{ $program->degree }} &bull; Akreditasi {{ $program->accreditation }} &bull; Urutan {{ $program->sort_order }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-gutter-md border-t border-outline-variant/70 pt-gutter-sm font-label text-label-sm">
                            <a href="{{ route('admin.study-programs.edit', $program) }}" class="text-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.study-programs.destroy', $program) }}" onsubmit="return confirm('Hapus program studi ini? Tindakan ini tidak dapat dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error hover:underline">Hapus</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada program studi yang cocok.</p>
                @endforelse
            </div>

            {{ $programs->links('components.public.pagination', ['noun' => 'program studi']) }}
        </section>

        <section class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg xl:col-span-5" aria-label="Formulir Tambah atau Ubah Program Studi">
            <div class="flex items-start justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-primary">{{ $editing ? 'Form Edit Program Studi' : 'Form Tambah Program Studi' }}</h2>
                @if ($editing)
                    <a href="{{ route('admin.study-programs.create') }}" class="font-label text-label-sm text-primary hover:underline">Batalkan edit</a>
                @endif
            </div>

            <x-admin.form-errors />

            <form method="POST" action="{{ $formAction }}" class="flex flex-col gap-gutter-md">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <x-admin.input name="name" label="Nama Program Studi" :value="$editing?->name ?? ''" required :maxlength="150" placeholder="Contoh: Teknologi Produksi Tanaman" />

                <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                    <x-admin.select name="degree" label="Jenjang" :options="['D3' => 'D3 — Ahli Madya', 'D4' => 'D4 — Sarjana Terapan']" :selected="$editing?->degree ?? 'D3'" required />
                    <x-admin.input name="accreditation" label="Akreditasi" :value="$editing?->accreditation ?? ''" required :maxlength="50" placeholder="Contoh: Unggul / A" />
                </div>

                <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                    <x-admin.input name="icon" label="Ikon (Material Symbols)" :value="$editing?->icon ?? ''" :maxlength="50" placeholder="school" help="Nama ikon Material Symbols, mis. agriculture, pets, set_meal." />
                    <x-admin.input name="sort_order" label="Urutan" type="number" :value="$editing?->sort_order ?? 0" min="0" step="1" />
                </div>

                <x-admin.textarea name="summary" label="Ringkasan" :value="$editing?->summary ?? ''" :rows="2" placeholder="Ringkasan singkat yang tampil di kartu program studi." />
                <x-admin.textarea name="description" label="Deskripsi" :value="$editing?->description ?? ''" :rows="4" required placeholder="Deskripsi lengkap program studi..." />
                <x-admin.textarea name="competencies" label="Kompetensi Lulusan" :value="$competenciesValue" :rows="5" placeholder="Satu kompetensi per baris..." help="Tulis satu kompetensi lulusan pada setiap baris." />

                <div class="flex flex-col gap-gutter-sm sm:flex-row">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-gutter-sm rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                        <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Prodi' }}</span>
                    </button>
                    @if ($editing)
                        <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant px-gutter-lg py-3 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Batal</a>
                    @endif
                </div>
            </form>
        </section>
    </div>
@endsection
