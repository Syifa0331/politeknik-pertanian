@extends('layouts.admin')

@php
    $formAction = $editing
        ? route('admin.users.update', $editing)
        : route('admin.users.store');

    $roleOptions = [];
    foreach ($roles as $role) {
        $roleOptions[$role->value] = $role->label();
    }
@endphp

@section('title', 'Manajemen Pengguna')

@section('content')
    <x-admin.page-heading
        eyebrow="Administrasi"
        title="Manajemen Pengguna"
        description="Kelola akun Admin dan Editor yang dapat mengakses Portal Admin Politeknik Pertanian Nusantara. Pengunjung publik tidak perlu mendaftar akun."
    />

    <div class="grid grid-cols-1 items-start gap-gutter-xl xl:grid-cols-12">
        <section class="flex flex-col gap-gutter-md xl:col-span-7" aria-label="Daftar Pengguna">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-on-surface">Daftar Pengguna</h2>
                <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-gutter-xs rounded bg-primary px-gutter-md py-2 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
                    <span>Tambah Pengguna</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.users.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="user-search" class="sr-only">Cari pengguna</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-on-surface-variant" aria-hidden="true">search</span>
                        <input id="user-search" name="q" type="search" value="{{ $q }}" placeholder="Cari nama atau email pengguna..." class="w-full rounded border border-outline bg-surface-container-lowest py-2.5 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                </div>
                <div class="flex items-center gap-gutter-sm">
                    <button type="submit" class="rounded bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">Cari</button>
                    @if ($q !== '')
                        <a href="{{ route('admin.users.index') }}" class="rounded border border-outline-variant px-gutter-md py-2.5 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">Reset</a>
                    @endif
                </div>
            </form>

            {{-- Tabel desktop --}}
            <div class="hidden overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest md:block">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Nama</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Email</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Peran</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-sm uppercase text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-gutter-md py-3">
                                    <div class="flex items-center gap-gutter-sm">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-container font-label text-label-lg text-on-primary-container" aria-hidden="true">
                                            {{ mb_strtoupper(mb_substr(trim($user->name), 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-label text-label-lg text-on-surface">{{ $user->name }}</p>
                                            @if (auth()->id() === $user->id)
                                                <span class="inline-flex rounded-full bg-surface-container px-2 py-0.5 font-label text-label-sm text-on-surface-variant">Anda</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="break-all px-gutter-md py-3 font-body text-body-sm text-on-surface-variant">{{ $user->email }}</td>
                                <td class="px-gutter-md py-3">
                                    @if ($user->isAdmin())
                                        <span class="inline-flex items-center gap-1 rounded-full bg-primary-container px-2.5 py-1 font-label text-label-sm text-on-primary-container">
                                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">admin_panel_settings</span>
                                            {{ $user->role->label() }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-secondary-container px-2.5 py-1 font-label text-label-sm text-on-secondary-container">
                                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit_note</span>
                                            {{ $user->role->label() }}
                                        </span>
                                    @endif
                                    <p class="mt-1 font-body text-[13px] leading-5 text-on-surface-variant tabular-nums">{{ $user->created_at?->format('d/m/Y') ?? '—' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-gutter-md py-3 font-label text-label-sm">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="mr-2 text-primary hover:underline">Ubah</a>
                                    @if (auth()->id() !== $user->id)
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Hapus akun pengguna ini? Tindakan ini tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-error hover:underline">Hapus</button>
                                        </form>
                                    @else
                                        <span class="font-body text-[13px] leading-5 text-on-surface-variant">Akun aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada pengguna yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Kartu mobile --}}
            <div class="flex flex-col gap-gutter-sm md:hidden">
                @forelse ($users as $user)
                    <article class="flex flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-md">
                        <div class="flex items-start justify-between gap-gutter-sm">
                            <div class="flex min-w-0 items-center gap-gutter-sm">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-container font-label text-label-lg text-on-primary-container" aria-hidden="true">
                                    {{ mb_strtoupper(mb_substr(trim($user->name), 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="font-label text-label-lg text-on-surface">{{ $user->name }}</p>
                                    <p class="break-all font-body text-[13px] leading-5 text-on-surface-variant">{{ $user->email }}</p>
                                    @if (auth()->id() === $user->id)
                                        <span class="mt-1 inline-flex rounded-full bg-surface-container px-2 py-0.5 font-label text-label-sm text-on-surface-variant">Anda</span>
                                    @endif
                                </div>
                            </div>
                            @if ($user->isAdmin())
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-primary-container px-2.5 py-1 font-label text-label-sm text-on-primary-container">
                                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">admin_panel_settings</span>
                                    {{ $user->role->label() }}
                                </span>
                            @else
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-secondary-container px-2.5 py-1 font-label text-label-sm text-on-secondary-container">
                                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit_note</span>
                                    {{ $user->role->label() }}
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between gap-gutter-sm border-t border-outline-variant/70 pt-gutter-sm">
                            <span class="font-body text-[13px] leading-5 text-on-surface-variant tabular-nums">Terdaftar {{ $user->created_at?->format('d/m/Y') ?? '—' }}</span>
                            <div class="flex items-center gap-gutter-md font-label text-label-sm">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-primary hover:underline">Ubah</a>
                                @if (auth()->id() !== $user->id)
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun pengguna ini? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-error hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada pengguna yang cocok.</p>
                @endforelse
            </div>

            {{ $users->links('components.public.pagination', ['noun' => 'pengguna']) }}
        </section>

        <section class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg xl:col-span-5" aria-label="Formulir Tambah atau Ubah Pengguna">
            <div class="flex items-start justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-primary">{{ $editing ? 'Form Edit Pengguna' : 'Form Tambah Pengguna' }}</h2>
                @if ($editing)
                    <a href="{{ route('admin.users.create') }}" class="font-label text-label-sm text-primary hover:underline">Batalkan edit</a>
                @endif
            </div>

            <x-admin.form-errors />

            <form method="POST" action="{{ $formAction }}" class="flex flex-col gap-gutter-md">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <x-admin.input name="name" label="Nama Lengkap" :value="$editing?->name ?? ''" required :maxlength="255" autocomplete="name" />
                <x-admin.input name="email" label="Email" type="email" :value="$editing?->email ?? ''" required :maxlength="255" autocomplete="email" />

                <x-admin.select
                    name="role"
                    label="Peran"
                    :options="$roleOptions"
                    :selected="$editing?->role?->value ?? 'editor'"
                    required
                    :help="$editing && auth()->id() === $editing->id ? 'Anda tidak dapat mengubah peran akun sendiri.' : 'Admin dapat mengelola semua modul; Editor hanya berita dan pengumuman.'"
                />

                <x-admin.input
                    name="password"
                    label="Password"
                    type="password"
                    value=""
                    :required="! $editing"
                    :bind-old="false"
                    autocomplete="new-password"
                    :help="$editing ? 'Kosongkan jika tidak ingin mengubah password. Minimal 8 karakter.' : 'Minimal 8 karakter.'"
                />
                <x-admin.input
                    name="password_confirmation"
                    label="Konfirmasi Password"
                    type="password"
                    value=""
                    :required="! $editing"
                    :bind-old="false"
                    autocomplete="new-password"
                />

                <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</span>
                </button>
            </form>
        </section>
    </div>
@endsection
