@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="flex flex-col gap-gutter-sm">
        <p class="font-label text-label-sm uppercase tracking-[0.16em] text-primary">Administrasi</p>
        <h1 class="font-headline text-headline-lg-mobile text-on-surface sm:text-headline-lg">Manajemen Pengguna</h1>
        <p class="max-w-2xl font-body text-body-md text-on-surface-variant text-pretty">
            Daftar akun Admin dan Editor yang dapat mengakses Portal Admin Politeknik Pertanian Nusantara.
        </p>
    </div>

    {{-- Tampilan kartu untuk layar kecil --}}
    <section class="flex flex-col gap-gutter-sm md:hidden" aria-label="Daftar pengguna">
        @forelse ($users as $user)
            <article class="flex flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-md">
                <div class="flex items-start justify-between gap-gutter-sm">
                    <div class="flex min-w-0 items-center gap-gutter-sm">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-container font-label text-label-lg text-on-primary-container" aria-hidden="true">
                            {{ mb_strtoupper(mb_substr(trim($user->name), 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="font-label text-label-lg text-on-surface">{{ $user->name }}</p>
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

                <dl class="flex flex-col gap-gutter-xs border-t border-outline-variant/70 pt-gutter-sm">
                    <div class="flex flex-col gap-0.5">
                        <dt class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Email</dt>
                        <dd class="break-all font-body text-body-sm text-on-surface">{{ $user->email }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-gutter-sm">
                        <dt class="font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Terdaftar</dt>
                        <dd class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $user->created_at?->format('d/m/Y') ?? '—' }}</dd>
                    </div>
                </dl>
            </article>
        @empty
            <p class="rounded-md border border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">
                Belum ada pengguna terdaftar.
            </p>
        @endforelse
    </section>

    {{-- Tampilan tabel untuk layar sedang & besar --}}
    <section class="hidden overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest md:block" aria-label="Daftar pengguna">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] border-collapse text-left">
                <thead class="bg-surface-container-low">
                    <tr class="border-b border-outline-variant">
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Nama</th>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Email</th>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Peran</th>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-sm uppercase tracking-[0.08em] text-on-surface-variant">Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-b border-outline-variant/70 last:border-b-0">
                            <td class="px-gutter-lg py-3">
                                <div class="flex items-center gap-gutter-sm">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-container font-label text-label-lg text-on-primary-container" aria-hidden="true">
                                        {{ mb_strtoupper(mb_substr(trim($user->name), 0, 1)) }}
                                    </span>
                                    <span class="font-label text-label-lg text-on-surface">{{ $user->name }}</span>
                                    @if (auth()->id() === $user->id)
                                        <span class="rounded-full bg-surface-container px-2 py-0.5 font-label text-label-sm text-on-surface-variant">Anda</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-gutter-lg py-3 font-body text-body-sm text-on-surface-variant">{{ $user->email }}</td>
                            <td class="px-gutter-lg py-3">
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
                            </td>
                            <td class="whitespace-nowrap px-gutter-lg py-3 font-body text-body-sm text-on-surface-variant tabular-nums">
                                {{ $user->created_at?->format('d/m/Y') ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $users->links('components.public.pagination', ['noun' => 'pengguna']) }}
@endsection
