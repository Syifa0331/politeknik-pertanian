@extends('layouts.auth')

@section('title', 'Masuk Portal Admin — Politeknik Pertanian Nusantara')

@section('content')
    <div class="grid min-h-screen lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
        {{-- Panel merek (desktop) --}}
        <aside class="relative hidden overflow-hidden bg-nav-surface text-on-nav-surface lg:flex lg:flex-col lg:justify-between">
            <img
                src="{{ asset('images/hero-campus-agri.jpg') }}"
                alt=""
                aria-hidden="true"
                class="absolute inset-0 h-full w-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-nav-surface/95 via-nav-surface/90 to-nav-surface/95" aria-hidden="true"></div>

            <div class="relative flex flex-col gap-gutter-xl p-gutter-xl">
                <a href="{{ route('beranda') }}" class="inline-flex w-fit items-center gap-gutter-sm" aria-label="Politeknik Pertanian Nusantara — Beranda">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded bg-accent text-on-accent">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">agriculture</span>
                    </span>
                    <span class="flex flex-col">
                        <span class="font-headline text-title-md leading-tight text-on-primary">Politeknik Pertanian Nusantara</span>
                        <span class="font-body text-body-sm text-on-primary/80">Portal Admin</span>
                    </span>
                </a>

                <div class="flex max-w-lg flex-col gap-gutter-md pt-gutter-xl">
                    <p class="font-label text-label-sm uppercase tracking-[0.18em] text-secondary-container">Portal Admin</p>
                    <h1 class="font-headline text-headline-lg text-on-primary">Kelola Konten &amp; Unit Usaha Kampus</h1>
                    <p class="font-body text-body-lg text-on-primary/85 text-pretty">
                        Satu pintu untuk mengelola informasi institusi, berita dan pengumuman, serta promosi produk unit usaha Politeknik Pertanian Nusantara.
                    </p>
                </div>

                <ul class="flex max-w-md flex-col gap-gutter-sm pt-gutter-md">
                    <li class="flex items-start gap-gutter-sm font-body text-body-md text-on-primary/90">
                        <span class="material-symbols-outlined mt-0.5 text-secondary-container" aria-hidden="true">newspaper</span>
                        <span>Berita &amp; pengumuman kampus</span>
                    </li>
                    <li class="flex items-start gap-gutter-sm font-body text-body-md text-on-primary/90">
                        <span class="material-symbols-outlined mt-0.5 text-secondary-container" aria-hidden="true">inventory_2</span>
                        <span>Profil, program studi, fasilitas &amp; produk unit usaha</span>
                    </li>
                    <li class="flex items-start gap-gutter-sm font-body text-body-md text-on-primary/90">
                        <span class="material-symbols-outlined mt-0.5 text-secondary-container" aria-hidden="true">manage_accounts</span>
                        <span>Pengelolaan pengguna untuk Admin</span>
                    </li>
                </ul>
            </div>

            <p class="relative p-gutter-xl font-body text-body-sm text-on-primary/70">&copy; 2026 Politeknik Pertanian Nusantara</p>
        </aside>

        {{-- Formulir login --}}
        <main class="flex min-h-screen flex-col justify-center px-gutter-md py-gutter-xl sm:px-gutter-xl">
            <div class="mx-auto flex w-full max-w-md flex-col gap-gutter-lg">
                <a href="{{ route('beranda') }}" class="inline-flex w-fit items-center gap-gutter-sm lg:hidden" aria-label="Politeknik Pertanian Nusantara — Beranda">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-accent text-on-accent">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">agriculture</span>
                    </span>
                    <span class="flex flex-col">
                        <span class="font-headline text-title-md leading-tight text-on-surface">Politeknik Pertanian Nusantara</span>
                        <span class="font-body text-body-sm text-on-surface-variant">Portal Admin</span>
                    </span>
                </a>

                <div class="flex flex-col gap-gutter-xs">
                    <p class="font-label text-label-sm uppercase tracking-[0.18em] text-primary">Portal Admin</p>
                    <h2 class="font-headline text-headline-lg-mobile text-on-surface sm:text-headline-lg">Masuk ke Portal Admin</h2>
                    <p class="font-body text-body-md text-on-surface-variant">Gunakan akun Admin atau Editor yang terdaftar untuk melanjutkan.</p>
                </div>

                @if (session('status'))
                    <div class="flex items-start gap-gutter-sm rounded border border-success/30 bg-success-container px-gutter-md py-gutter-sm text-on-success-container" role="status">
                        <span class="material-symbols-outlined mt-0.5 text-title-md text-success" aria-hidden="true">check_circle</span>
                        <p class="font-body text-body-sm">{{ session('status') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="flex items-start gap-gutter-sm rounded border border-error/30 bg-error-container px-gutter-md py-gutter-sm text-on-error-container" role="alert">
                        <span class="material-symbols-outlined mt-0.5 text-title-md text-error" aria-hidden="true">error</span>
                        <p class="font-body text-body-sm">{{ $errors->first() }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg" novalidate>
                    @csrf

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="email" class="font-label text-label-lg text-on-surface">Alamat Email</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-on-surface-variant" aria-hidden="true">
                                <span class="material-symbols-outlined text-title-md">mail</span>
                            </span>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                inputmode="email"
                                placeholder="nama@politeknik.ac.id"
                                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                class="w-full rounded border bg-surface-container-lowest py-2.5 pl-11 pr-3 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25 {{ $errors->has('email') ? 'border-error' : 'border-outline-variant' }}"
                            >
                        </div>
                        @error('email')
                            <p id="email-error" class="font-body text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-gutter-xs" x-data="{ showPassword: false }">
                        <label for="password" class="font-label text-label-lg text-on-surface">Password</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-on-surface-variant" aria-hidden="true">
                                <span class="material-symbols-outlined text-title-md">lock</span>
                            </span>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                class="w-full rounded border bg-surface-container-lowest py-2.5 pl-11 pr-12 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/25 {{ $errors->has('password') ? 'border-error' : 'border-outline-variant' }}"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-on-surface-variant transition-colors duration-150 hover:text-primary"
                                :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                :title="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                aria-label="Tampilkan password"
                                title="Tampilkan password"
                            >
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true" x-text="showPassword ? 'visibility_off' : 'visibility'">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" class="font-body text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                        <label for="remember" class="inline-flex cursor-pointer items-center gap-gutter-sm font-body text-body-sm text-on-surface-variant">
                            <input
                                id="remember"
                                name="remember"
                                type="checkbox"
                                value="1"
                                @checked(old('remember'))
                                class="h-4 w-4 rounded border-outline-variant text-primary accent-primary focus:ring-2 focus:ring-primary/30"
                            >
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center gap-gutter-sm rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary-container focus-visible:outline-accent"
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                        <span>Masuk ke Dashboard</span>
                    </button>
                </form>

                <div class="flex flex-col gap-gutter-xs">
                    <p class="font-body text-body-sm text-on-surface-variant">
                        Lupa password atau belum memiliki akun? Hubungi Admin portal untuk bantuan akses.
                    </p>
                    <a href="{{ route('beranda') }}" class="inline-flex w-fit items-center gap-gutter-xs font-label text-label-lg text-primary transition-colors duration-150 hover:text-on-primary-container">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke situs publik</span>
                    </a>
                </div>
            </div>
        </main>
    </div>
@endsection
