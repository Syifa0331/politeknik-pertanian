@extends('layouts.admin')

@php
    $formAction = $editing
        ? route('admin.site-links.update', $editing)
        : route('admin.site-links.store');
@endphp

@section('title', 'Tautan Situs')

@section('content')
    <x-admin.page-heading
        eyebrow="Konten Institusi"
        title="Kelola Tautan Situs"
        description="Kelola tautan footer dan tautan layanan eksternal portal, seperti SIAKAD, PMB, serta layanan pengelola. Grup tautan tampil sebagai kolom di footer."
    />

    <div class="grid grid-cols-1 items-start gap-gutter-xl xl:grid-cols-12">
        <section class="flex flex-col gap-gutter-md xl:col-span-7" aria-label="Daftar Tautan Situs">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-on-surface">Daftar Tautan</h2>
                <a href="{{ route('admin.site-links.create') }}" class="inline-flex items-center gap-gutter-xs rounded bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                    <span>Tambah Tautan</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.site-links.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="link-search" class="sr-only">Cari tautan</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-on-surface-variant" aria-hidden="true">search</span>
                        <input id="link-search" name="q" type="search" value="{{ $q }}" placeholder="Cari grup, label, atau URL..." class="w-full rounded border border-outline bg-surface-container-lowest py-2.5 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                </div>
                <div class="flex items-center gap-gutter-sm">
                    <button type="submit" class="rounded bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">Cari</button>
                    @if ($q !== '')
                        <a href="{{ route('admin.site-links.index') }}" class="rounded border border-outline-variant px-gutter-md py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Reset</a>
                    @endif
                </div>
            </form>

            <div class="hidden overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest md:block">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Grup</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Label &amp; URL</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Urutan</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($links as $link)
                            <tr>
                                <td class="px-gutter-md py-3 font-label text-label-sm text-on-surface">{{ $link->group_name }}</td>
                                <td class="px-gutter-md py-3">
                                    <p class="font-title text-title-md text-on-surface">{{ $link->label }}</p>
                                    <p class="max-w-xs truncate font-mono text-mono-sm text-on-surface-variant" title="{{ $link->url }}">{{ $link->url }}</p>
                                </td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-on-surface tabular-nums">{{ $link->sort_order }}</td>
                                <td class="whitespace-nowrap px-gutter-md py-3 font-label text-label-sm">
                                    <a href="{{ route('admin.site-links.edit', $link) }}" class="mr-2 text-primary hover:underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.site-links.destroy', $link) }}" class="inline" onsubmit="return confirm('Hapus tautan ini? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-error hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada tautan yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-gutter-sm md:hidden">
                @forelse ($links as $link)
                    <article class="flex flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-md">
                        <div>
                            <p class="font-label text-label-sm text-on-surface-variant">{{ $link->group_name }} &bull; Urutan {{ $link->sort_order }}</p>
                            <p class="font-title text-title-md text-on-surface">{{ $link->label }}</p>
                            <p class="break-all font-mono text-mono-sm text-on-surface-variant">{{ $link->url }}</p>
                        </div>
                        <div class="flex items-center gap-gutter-md border-t border-outline-variant/70 pt-gutter-sm font-label text-label-sm">
                            <a href="{{ route('admin.site-links.edit', $link) }}" class="text-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.site-links.destroy', $link) }}" onsubmit="return confirm('Hapus tautan ini? Tindakan ini tidak dapat dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error hover:underline">Hapus</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada tautan yang cocok.</p>
                @endforelse
            </div>

            {{ $links->links('components.public.pagination', ['noun' => 'tautan']) }}
        </section>

        <section class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg xl:col-span-5" aria-label="Formulir Tambah atau Ubah Tautan Situs">
            <div class="flex items-start justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-primary">{{ $editing ? 'Form Edit Tautan' : 'Form Tambah Tautan' }}</h2>
                @if ($editing)
                    <a href="{{ route('admin.site-links.create') }}" class="font-label text-label-sm text-primary hover:underline">Batalkan edit</a>
                @endif
            </div>

            <x-admin.form-errors />

            <form method="POST" action="{{ $formAction }}" class="flex flex-col gap-gutter-md">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <x-admin.input
                    name="group_name"
                    label="Nama Grup"
                    :value="$editing?->group_name ?? ''"
                    required
                    :maxlength="100"
                    list="site-link-groups"
                    :help="$groups !== [] ? 'Grup yang sudah ada: '.implode(', ', $groups) : 'Contoh: Layanan & Pengelola'"
                />
                <datalist id="site-link-groups">
                    @foreach ($groups as $group)
                        <option value="{{ $group }}"></option>
                    @endforeach
                </datalist>

                <x-admin.input name="label" label="Label Tautan" :value="$editing?->label ?? ''" required :maxlength="150" placeholder="Contoh: Sistem Informasi Akademik (SIAKAD)" />
                <x-admin.input name="url" label="URL Tautan" :value="$editing?->url ?? ''" required :maxlength="2048" placeholder="https://... atau /halaman" help="Bisa berupa URL lengkap (https://...) atau path internal (mis. /admin/login)." />
                <x-admin.input name="sort_order" label="Urutan" type="number" :value="$editing?->sort_order ?? 0" min="0" step="1" />

                <div class="flex flex-col gap-gutter-sm sm:flex-row">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-gutter-sm rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                        <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Tautan' }}</span>
                    </button>
                    @if ($editing)
                        <a href="{{ route('admin.site-links.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant px-gutter-lg py-3 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Batal</a>
                    @endif
                </div>
            </form>
        </section>
    </div>
@endsection
