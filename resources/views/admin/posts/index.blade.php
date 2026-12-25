@extends('layouts.admin')

@php
    $isPengumuman = $type->value === 'pengumuman';
    $noun = $isPengumuman ? 'pengumuman' : 'berita';
    $label = $isPengumuman ? 'Pengumuman' : 'Berita';

    $categoryOptions = [];
    foreach ($categories as $category) {
        $categoryOptions[$category] = $category;
    }
    if ($editing && filled($editing->category) && ! array_key_exists($editing->category, $categoryOptions)) {
        $categoryOptions[$editing->category] = $editing->category;
    }

    $statusValue = old('status', $editing ? ($editing->published_at ? 'terbit' : 'draf') : 'terbit');
    $formAction = $editing
        ? route('admin.posts.update', $editing)
        : route('admin.posts.store');
@endphp

@section('title', $isPengumuman ? 'Kelola Pengumuman' : 'Kelola Berita')

@section('content')
    <x-admin.page-heading
        eyebrow="Manajemen Konten"
        :title="$isPengumuman ? 'Kelola Pengumuman Kampus' : 'Kelola Berita Kampus'"
        :description="'Tulis, sunting, terbitkan, atau hapus '.$noun.'. Konten yang berstatus Terbit dan bertanggal hari ini atau sebelumnya otomatis tampil di halaman publik.'"
    />

    <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Jenis konten editorial">
        <a
            href="{{ route('admin.posts.index', ['type' => 'berita']) }}"
            @if (! $isPengumuman) aria-current="page" @endif
            class="inline-flex items-center gap-gutter-xs rounded-full px-gutter-md py-2 font-label text-label-lg transition-colors duration-150 {{ ! $isPengumuman ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low' }}"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">newspaper</span>
            <span>Berita</span>
        </a>
        <a
            href="{{ route('admin.posts.index', ['type' => 'pengumuman']) }}"
            @if ($isPengumuman) aria-current="page" @endif
            class="inline-flex items-center gap-gutter-xs rounded-full px-gutter-md py-2 font-label text-label-lg transition-colors duration-150 {{ $isPengumuman ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low' }}"
        >
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">campaign</span>
            <span>Pengumuman</span>
        </a>
    </div>

    <div class="grid grid-cols-1 items-start gap-gutter-xl xl:grid-cols-12">
        {{-- Daftar konten --}}
        <section class="flex flex-col gap-gutter-md xl:col-span-7" aria-label="Daftar {{ $label }}">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-on-surface">Daftar {{ $label }}</h2>
                <a href="{{ route('admin.posts.create', ['type' => $type->value]) }}" class="inline-flex items-center gap-gutter-xs rounded bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                    <span>Tambah {{ $label }}</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.posts.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
                <input type="hidden" name="type" value="{{ $type->value }}">
                <div class="flex-1">
                    <label for="post-search" class="sr-only">Cari {{ $noun }}</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-on-surface-variant" aria-hidden="true">search</span>
                        <input
                            id="post-search"
                            name="q"
                            type="search"
                            value="{{ $q }}"
                            placeholder="Cari judul, kategori, atau penulis..."
                            class="w-full rounded border border-outline bg-surface-container-lowest py-2.5 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                        >
                    </div>
                </div>
                <div class="flex items-center gap-gutter-sm">
                    <button type="submit" class="rounded bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">Cari</button>
                    @if ($q !== '')
                        <a href="{{ route('admin.posts.index', ['type' => $type->value]) }}" class="rounded border border-outline-variant px-gutter-md py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Reset</a>
                    @endif
                </div>
            </form>

            {{-- Tabel desktop --}}
            <div class="hidden overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest md:block">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Judul</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Kategori</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Status</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($posts as $post)
                            <tr>
                                <td class="px-gutter-md py-3">
                                    <p class="font-title text-title-md text-on-surface">{{ $post->title }}</p>
                                    <p class="font-body text-[13px] leading-5 text-on-surface-variant tabular-nums">
                                        {{ $post->published_at?->format('d/m/Y') ?? 'Belum dijadwalkan' }} &bull; {{ $post->authorDisplayName() }}
                                    </p>
                                </td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-on-surface-variant">{{ filled($post->category) ? $post->category : '—' }}</td>
                                <td class="px-gutter-md py-3">
                                    @php($status = $post->statusLabel())
                                    <span class="inline-flex rounded-full px-gutter-sm py-0.5 font-label text-label-sm {{ $status === 'Terbit' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">{{ $status }}</span>
                                </td>
                                <td class="whitespace-nowrap px-gutter-md py-3 font-label text-label-sm">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="mr-2 text-primary hover:underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="inline" onsubmit="return confirm('Hapus {{ $noun }} ini? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-error hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada {{ $noun }} yang cocok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Kartu mobile --}}
            <div class="flex flex-col gap-gutter-sm md:hidden">
                @forelse ($posts as $post)
                    <article class="flex flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-md">
                        <div class="flex items-start justify-between gap-gutter-sm">
                            <div class="min-w-0">
                                <p class="font-title text-title-md text-on-surface">{{ $post->title }}</p>
                                <p class="mt-0.5 font-body text-[13px] leading-5 text-on-surface-variant tabular-nums">{{ $post->published_at?->format('d/m/Y') ?? 'Belum dijadwalkan' }} &bull; {{ $post->category ?? '—' }}</p>
                            </div>
                            @php($status = $post->statusLabel())
                            <span class="inline-flex shrink-0 rounded-full px-gutter-sm py-0.5 font-label text-label-sm {{ $status === 'Terbit' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">{{ $status }}</span>
                        </div>
                        <div class="flex items-center gap-gutter-md border-t border-outline-variant/70 pt-gutter-sm font-label text-label-sm">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Hapus {{ $noun }} ini? Tindakan ini tidak dapat dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error hover:underline">Hapus</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada {{ $noun }} yang cocok.</p>
                @endforelse
            </div>

            {{ $posts->links('components.public.pagination', ['noun' => $noun]) }}
        </section>

        {{-- Form tambah / edit --}}
        <section class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg xl:col-span-5" aria-label="Formulir Tambah atau Ubah {{ $label }}">
            <div class="flex items-start justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-primary">{{ $editing ? 'Form Edit '.$label : 'Form Tambah '.$label }}</h2>
                @if ($editing)
                    <a href="{{ route('admin.posts.create', ['type' => $type->value]) }}" class="font-label text-label-sm text-primary hover:underline">Batalkan edit</a>
                @endif
            </div>

            <x-admin.form-errors />

            <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif
                <input type="hidden" name="type" value="{{ old('type', $editing?->type?->value ?? $type->value) }}">

                <x-admin.input name="title" :label="'Judul '.$label" :value="$editing?->title ?? ''" required :maxlength="200" :placeholder="'Masukkan judul '.strtolower($label)" />

                <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                    <x-admin.select name="category" label="Kategori" :options="$categoryOptions" :selected="$editing?->category" />
                    <x-admin.select name="status" label="Status Publikasi" :options="['terbit' => 'Terbit', 'draf' => 'Draf']" :selected="$statusValue" required />
                </div>

                <x-admin.input name="published_at" label="Tanggal Publikasi" type="date" :value="$editing?->published_at?->format('Y-m-d') ?? ''" help="Kosongkan untuk memakai tanggal hari ini saat berstatus Terbit. Tanggal di masa depan menjadi Terjadwal." />

                <x-admin.textarea name="excerpt" label="Ringkasan" :value="$editing?->excerpt ?? ''" :rows="2" :maxlength="500" placeholder="Ringkasan singkat yang tampil di kartu berita (opsional)." />

                <x-admin.textarea name="body" :label="'Isi '.$label" :value="$editing?->body ?? ''" :rows="7" required placeholder="Tulis isi lengkap di sini. Pisahkan antar paragraf dengan baris kosong." help="Pisahkan antar paragraf dengan satu baris kosong." />

                <x-admin.input name="author_name" label="Nama Penulis" :value="$editing?->author_name ?? ''" :maxlength="120" :placeholder="auth()->user()->name" help="Kosongkan untuk memakai nama akun Anda." />

                <x-admin.image-field name="image" label="Foto Utama" :current="$editing?->image_url" />

                <x-admin.input name="image_alt" label="Teks Alternatif Gambar" :value="$editing?->image_alt ?? ''" :maxlength="255" placeholder="Deskripsi singkat isi gambar" />

                <div class="flex flex-col gap-gutter-sm sm:flex-row">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-gutter-sm rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                        <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan '.$label }}</span>
                    </button>
                    @if ($editing)
                        <a href="{{ route('admin.posts.index', ['type' => $type->value]) }}" class="inline-flex items-center justify-center rounded border border-outline-variant px-gutter-lg py-3 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Batal</a>
                    @endif
                </div>
            </form>
        </section>
    </div>
@endsection
