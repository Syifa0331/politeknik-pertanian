@extends('layouts.admin')

@php
    $categoryOptions = [];
    foreach ($categories as $category) {
        $categoryOptions[$category->value] = $category->label();
    }

    $availabilityOptions = [];
    foreach ($availabilities as $availability) {
        $availabilityOptions[$availability->value] = $availability->label();
    }

    $formAction = $editing
        ? route('admin.products.update', $editing)
        : route('admin.products.store');
@endphp

@section('title', 'Kelola Produk')

@section('content')
    <x-admin.page-heading
        eyebrow="Unit Usaha Kampus"
        title="Kelola Produk Unit Usaha"
        description="Kelola katalog produk unit usaha kampus. Hanya produk berstatus Terbit yang tampil di katalog publik; produk unggulan yang terbit tampil di beranda maksimal empat produk."
    />

    <div class="grid grid-cols-1 items-start gap-gutter-xl xl:grid-cols-12">
        {{-- Daftar produk --}}
        <section class="flex flex-col gap-gutter-md xl:col-span-7" aria-label="Tabel Daftar Produk">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-on-surface">Daftar Produk Katalog</h2>
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-gutter-xs rounded bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                    <span>Tambah Produk</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.products.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="product-search" class="sr-only">Cari produk</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-on-surface-variant" aria-hidden="true">search</span>
                        <input
                            id="product-search"
                            name="q"
                            type="search"
                            value="{{ $q }}"
                            placeholder="Cari nama produk, unit usaha, atau deskripsi..."
                            class="w-full rounded border border-outline bg-surface-container-lowest py-2.5 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                        >
                    </div>
                </div>
                <div class="flex items-center gap-gutter-sm">
                    <button type="submit" class="rounded bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">Cari</button>
                    @if ($q !== '')
                        <a href="{{ route('admin.products.index') }}" class="rounded border border-outline-variant px-gutter-md py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Reset</a>
                    @endif
                </div>
            </form>

            {{-- Tabel desktop --}}
            <div class="hidden overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest md:block">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Produk</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Kategori</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Harga</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Status</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($products as $product)
                            <tr>
                                <td class="px-gutter-md py-3">
                                    <div class="flex items-center gap-gutter-sm">
                                        @if ($product->image_url)
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-10 w-10 shrink-0 rounded border border-outline-variant object-cover" loading="lazy">
                                        @else
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded border border-outline-variant bg-surface-container text-on-surface-variant" aria-hidden="true">
                                                <span class="material-symbols-outlined text-title-md">inventory_2</span>
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-title text-title-md text-on-surface">{{ $product->name }}</p>
                                            <p class="font-body text-[13px] leading-5 text-on-surface-variant">{{ $product->business_unit }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-3 font-body text-body-sm text-on-surface-variant">{{ $product->category_label }}</td>
                                <td class="whitespace-nowrap px-gutter-md py-3 font-body text-body-sm text-on-surface tabular-nums">{{ $product->price_unit }}</td>
                                <td class="px-gutter-md py-3">
                                    <div class="flex flex-wrap items-center gap-1">
                                        <span class="inline-flex rounded-full px-gutter-sm py-0.5 font-label text-label-sm {{ $product->availability->value === 'tersedia' ? 'bg-success-container text-on-success-container' : 'bg-error-container text-on-error-container' }}">{{ $product->availability_label }}</span>
                                        <span class="inline-flex rounded-full px-gutter-sm py-0.5 font-label text-label-sm {{ $product->is_published ? 'bg-primary-container text-on-primary-container' : 'bg-warning-container text-on-warning-container' }}">{{ $product->is_published ? 'Terbit' : 'Draf' }}</span>
                                        @if ($product->is_featured)
                                            <span class="inline-flex items-center gap-0.5 rounded-full bg-secondary-container px-gutter-sm py-0.5 font-label text-label-sm text-on-secondary-container">
                                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">star</span>
                                                Unggulan
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-gutter-md py-3 font-label text-label-sm">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="mr-2 text-primary hover:underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Hapus produk ini? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-error hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada produk yang cocok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Kartu mobile --}}
            <div class="flex flex-col gap-gutter-sm md:hidden">
                @forelse ($products as $product)
                    <article class="flex flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-md">
                        <div class="flex items-start gap-gutter-sm">
                            @if ($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-14 w-14 shrink-0 rounded border border-outline-variant object-cover" loading="lazy">
                            @else
                                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded border border-outline-variant bg-surface-container text-on-surface-variant" aria-hidden="true">
                                    <span class="material-symbols-outlined text-title-lg">inventory_2</span>
                                </span>
                            @endif
                            <div class="min-w-0 flex-1">
                                <p class="font-title text-title-md text-on-surface">{{ $product->name }}</p>
                                <p class="font-body text-[13px] leading-5 text-on-surface-variant">{{ $product->business_unit }}</p>
                                <p class="mt-1 font-title text-title-md text-primary tabular-nums">{{ $product->price_unit }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-1">
                            <span class="inline-flex rounded-full px-gutter-sm py-0.5 font-label text-label-sm {{ $product->availability->value === 'tersedia' ? 'bg-success-container text-on-success-container' : 'bg-error-container text-on-error-container' }}">{{ $product->availability_label }}</span>
                            <span class="inline-flex rounded-full px-gutter-sm py-0.5 font-label text-label-sm {{ $product->is_published ? 'bg-primary-container text-on-primary-container' : 'bg-warning-container text-on-warning-container' }}">{{ $product->is_published ? 'Terbit' : 'Draf' }}</span>
                            @if ($product->is_featured)
                                <span class="inline-flex rounded-full bg-secondary-container px-gutter-sm py-0.5 font-label text-label-sm text-on-secondary-container">Unggulan</span>
                            @endif
                            <span class="ml-auto font-body text-[13px] leading-5 text-on-surface-variant">{{ $product->category_label }}</span>
                        </div>
                        <div class="flex items-center gap-gutter-md border-t border-outline-variant/70 pt-gutter-sm font-label text-label-sm">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini? Tindakan ini tidak dapat dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error hover:underline">Hapus</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada produk yang cocok.</p>
                @endforelse
            </div>

            {{ $products->links('components.public.pagination', ['noun' => 'produk']) }}
        </section>

        {{-- Form tambah / edit --}}
        <section class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg xl:col-span-5" aria-label="Formulir Tambah atau Ubah Produk">
            <div class="flex items-start justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-primary">{{ $editing ? 'Form Edit Produk' : 'Form Tambah Produk' }}</h2>
                @if ($editing)
                    <a href="{{ route('admin.products.create') }}" class="font-label text-label-sm text-primary hover:underline">Batalkan edit</a>
                @endif
            </div>

            <x-admin.form-errors />

            <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <x-admin.image-field name="image" label="Foto Produk" :current="$editing?->image_url" help="Format JPG, PNG, atau WebP. Maksimal 2 MB." />

                <x-admin.input name="name" label="Nama Produk" :value="$editing?->name ?? ''" required :maxlength="150" placeholder="Contoh: Kopi Robusta Nusantara 250g" />

                <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                    <x-admin.select name="category" label="Kategori" :options="$categoryOptions" :selected="$editing?->category?->value" required placeholder="Pilih kategori" />
                    <x-admin.input name="business_unit" label="Unit Usaha" :value="$editing?->business_unit ?? ''" required :maxlength="150" placeholder="Contoh: Unit Agro-Pangan" />
                </div>

                <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-3">
                    <x-admin.input name="price" label="Harga (Rp)" type="number" :value="$editing?->price ?? ''" required min="0" step="1" inputmode="numeric" placeholder="45000" help="Bilangan bulat, tanpa titik." />
                    <x-admin.input name="unit" label="Satuan" :value="$editing?->unit ?? ''" required :maxlength="50" placeholder="bungkus" />
                    <x-admin.select name="availability" label="Ketersediaan" :options="$availabilityOptions" :selected="$editing?->availability?->value ?? 'tersedia'" required />
                </div>

                <x-admin.textarea name="description" label="Deskripsi Produk" :value="$editing?->description ?? ''" :rows="4" required placeholder="Jelaskan mutu, komposisi, dan cara pemesanan..." />

                <x-admin.input name="whatsapp_number" label="Nomor WhatsApp" :value="$editing?->whatsapp_number ?? '62'" required :maxlength="30" inputmode="tel" placeholder="6281234567890" help="Diawali 62 dan hanya berisi angka, tanpa spasi atau tanda +." />

                <div class="flex flex-col gap-gutter-sm rounded border border-outline-variant bg-surface-container-low p-gutter-md">
                    <x-admin.checkbox name="is_published" label="Terbitkan produk" :checked="$editing?->is_published ?? false" help="Produk hanya tampil di katalog publik jika dicentang." />
                    <x-admin.checkbox name="is_featured" label="Tandai sebagai produk unggulan" :checked="$editing?->is_featured ?? false" help="Produk unggulan yang terbit tampil di beranda (maksimal 4)." />
                </div>

                <div class="flex flex-col gap-gutter-sm sm:flex-row">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center gap-gutter-sm rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                        <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Produk' }}</span>
                    </button>
                    @if ($editing)
                        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant px-gutter-lg py-3 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Batal</a>
                    @endif
                </div>
            </form>
        </section>
    </div>
@endsection
