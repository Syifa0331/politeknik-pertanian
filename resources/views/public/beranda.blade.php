@extends('layouts.public')

@section('title', 'Beranda — Politeknik Pertanian Nusantara')
@section('meta_description', 'Portal resmi Politeknik Pertanian Nusantara: pendidikan vokasi agrikultur, berita kampus, pengumuman, program studi, fasilitas, dan produk unggulan unit usaha kampus.')

@section('content')
    {{-- 1. Hero Slider --}}
    <section
        class="border-b border-outline-variant bg-primary text-on-primary"
        aria-label="Sorotan Utama"
        x-data="heroSlider(@js($heroSlides), 7000)"
        x-on:mouseenter="paused = true"
        x-on:mouseleave="paused = false"
        x-on:focusin="paused = true"
        x-on:focusout="paused = false"
    >
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-gutter-xl px-gutter-md py-gutter-xl lg:grid-cols-12 lg:px-page-margin lg:py-section">
            <div class="flex flex-col gap-gutter-md lg:col-span-6">
                <span class="inline-flex self-start rounded-full bg-accent px-gutter-sm py-1 font-label text-label-sm text-on-accent" x-text="slides[current].eyebrow">{{ $heroSlides[0]['eyebrow'] }}</span>

                <h1 class="font-headline text-display-lg-mobile text-on-primary text-balance lg:text-display-lg" x-text="slides[current].title">{{ $heroSlides[0]['title'] }}</h1>

                <p class="max-w-prose font-body text-body-lg text-on-primary text-pretty" x-text="slides[current].description">{{ $heroSlides[0]['description'] }}</p>

                <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
                    <a :href="slides[current].primary_cta.url" class="inline-flex items-center justify-center gap-gutter-sm rounded bg-accent px-gutter-lg py-3 font-label text-label-lg text-on-accent transition-colors duration-150 hover:bg-secondary-container">
                        <span x-text="slides[current].primary_cta.label">{{ $heroSlides[0]['primary_cta']['label'] }}</span>
                    </a>
                    <a :href="slides[current].secondary_cta.url" class="inline-flex items-center justify-center gap-gutter-sm rounded border border-on-primary/40 px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-on-primary/10">
                        <span x-text="slides[current].secondary_cta.label">{{ $heroSlides[0]['secondary_cta']['label'] }}</span>
                    </a>
                </div>

                <div class="flex items-center gap-gutter-md pt-gutter-md">
                    <button type="button" x-on:click="prev()" aria-label="Slide sebelumnya" class="flex h-9 w-9 items-center justify-center rounded border border-on-primary/30 text-on-primary transition-colors duration-150 hover:bg-on-primary/10">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                    </button>

                    <div class="flex items-center gap-gutter-xs" role="tablist" aria-label="Pilih slide">
                        @foreach ($heroSlides as $index => $slide)
                            <button
                                type="button"
                                role="tab"
                                aria-label="Slide {{ $index + 1 }}"
                                :aria-selected="current === {{ $index }} ? 'true' : 'false'"
                                x-on:click="goTo({{ $index }})"
                                :class="current === {{ $index }} ? 'w-6 bg-accent' : 'w-2 bg-on-primary/40 hover:bg-on-primary/60'"
                                class="h-2 rounded-full transition-all duration-200 {{ $index === 0 ? 'w-6 bg-accent' : 'w-2 bg-on-primary/40' }}"
                            ></button>
                        @endforeach
                    </div>

                    <button type="button" x-on:click="next()" aria-label="Slide berikutnya" class="flex h-9 w-9 items-center justify-center rounded border border-on-primary/30 text-on-primary transition-colors duration-150 hover:bg-on-primary/10">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                    </button>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="relative h-64 w-full overflow-hidden rounded-md border border-on-primary/20 bg-inverse-surface sm:h-80 lg:h-96">
                    @foreach ($heroSlides as $index => $slide)
                        <img
                            src="{{ asset($slide['image']) }}"
                            alt="{{ $slide['image_alt'] }}"
                            x-show="current === {{ $index }}"
                            @if ($index > 0) x-cloak @endif
                            x-transition:enter="transition ease-surface-enter duration-[250ms]"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            x-transition:leave="transition ease-surface-exit duration-150"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="absolute inset-0 h-full w-full object-cover"
                            width="1376"
                            height="768"
                            @if ($index > 0) loading="lazy" @endif
                        >
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Sambutan Direktur --}}
    @if (! empty($director))
        <section class="border-b border-outline-variant bg-surface py-gutter-xl lg:py-section">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-gutter-xl px-gutter-md lg:grid-cols-12 lg:px-page-margin">
                <div class="lg:col-span-4">
                    <div class="overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest">
                        @if (! empty($director['image']))
                            <img src="{{ asset($director['image']) }}" alt="{{ $director['image_alt'] }}" class="h-80 w-full object-cover object-top" loading="lazy" width="896" height="1200">
                        @else
                            <div class="flex h-80 w-full items-center justify-center bg-primary-container text-on-primary-container">
                                <span class="material-symbols-outlined text-[64px]" aria-hidden="true">record_voice_over</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-md lg:col-span-8">
                    <span class="font-label text-label-sm uppercase tracking-wider text-secondary">{{ $director['eyebrow'] }}</span>

                    <h2 class="font-headline text-headline-lg-mobile text-primary text-balance lg:text-headline-lg">{{ $director['title'] }}</h2>

                    <div class="flex max-w-prose flex-col gap-gutter-sm font-body text-body-lg text-on-surface-variant text-pretty">
                        @forelse (preg_split('/\R{2,}/', trim((string) $director['quote'])) ?: [] as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p>{{ trim($paragraph) }}</p>
                            @endif
                        @empty
                            <p>{{ $director['quote'] }}</p>
                        @endforelse
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-gutter-md border-t border-outline-variant pt-gutter-md">
                        <div>
                            <p class="font-title text-title-md text-on-surface">{{ $director['name'] }}</p>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $director['role'] }}</p>
                        </div>

                        <a href="{{ route('profil') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:underline">
                            <span>Selengkapnya tentang Visi &amp; Misi</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 3. Berita & Pengumuman --}}
    <section class="border-b border-outline-variant bg-surface-container-low py-gutter-xl lg:py-section">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-gutter-xl px-gutter-md lg:grid-cols-12 lg:px-page-margin">
            <div class="flex flex-col gap-gutter-lg lg:col-span-8">
                <x-public.section-heading
                    eyebrow="Kabar Kampus"
                    title="Berita Terkini"
                    action-label="Semua Berita"
                    :action-url="route('berita.index')"
                    :bordered="true"
                />

                @if (! empty($latestNews))
                    <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-2">
                        @foreach ($latestNews as $post)
                            <x-public.news-card :post="$post" />
                        @endforeach
                    </div>
                @else
                    <p class="rounded-md border border-dashed border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada berita terbit.</p>
                @endif
            </div>

            <aside class="flex flex-col gap-gutter-lg lg:col-span-4" aria-label="Pengumuman Resmi">
                <x-public.section-heading eyebrow="Informasi Resmi" title="Pengumuman" size="md" :bordered="true" />

                <div class="divide-y divide-outline-variant rounded-md border border-outline-variant bg-surface-container-lowest">
                    @forelse ($announcements as $post)
                        <a href="{{ route('berita.detail', $post['slug']) }}" class="flex flex-col gap-gutter-xs p-gutter-md transition-colors duration-150 hover:bg-surface-container-low">
                            <span class="flex items-center gap-gutter-xs">
                                @if ($loop->first)
                                    <span class="inline-block h-2 w-2 rounded-full bg-accent" aria-hidden="true"></span>
                                @endif
                                <span class="font-label text-label-sm tabular-nums {{ $loop->first ? 'text-secondary' : 'text-on-surface-variant' }}">{{ $post['published_label'] }}</span>
                            </span>
                            <span class="font-title text-title-md text-on-surface">{{ $post['title'] }}</span>
                        </a>
                    @empty
                        <p class="p-gutter-md font-body text-body-sm text-on-surface-variant">Belum ada pengumuman terbit.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </section>

    {{-- 4. Program Studi --}}
    <section class="border-b border-outline-variant bg-surface py-gutter-xl lg:py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-lg px-gutter-md lg:px-page-margin">
            <x-public.section-heading
                eyebrow="Pendidikan Vokasi"
                title="Program Studi Unggulan"
                action-label="Lihat Kurikulum & Akreditasi"
                :action-url="route('program-studi')"
            />

            @if (! empty($studyPrograms))
                <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-2 lg:grid-cols-4">
                    @foreach ($studyPrograms as $program)
                        <x-public.program-card :program="$program" variant="compact" />
                    @endforeach
                </div>
            @else
                <p class="rounded-md border border-dashed border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada program studi yang ditambahkan.</p>
            @endif
        </div>
    </section>

    {{-- 5. Fasilitas Kampus --}}
    <section class="border-b border-outline-variant bg-surface-container-low py-gutter-xl lg:py-section">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-gutter-xl px-gutter-md lg:grid-cols-12 lg:px-page-margin">
            <div class="flex flex-col gap-gutter-md lg:col-span-6">
                <span class="font-label text-label-sm uppercase tracking-wider text-secondary">Sarana Praktik</span>

                <h2 class="font-headline text-headline-lg-mobile text-primary text-balance lg:text-headline-lg">Fasilitas Teaching Factory Berstandar Industri</h2>

                <p class="font-body text-body-md text-on-surface-variant text-pretty">Mahasiswa berlatih langsung menggunakan fasilitas produksi aktif yang juga menyuplai produk segar bagi masyarakat sekitar kampus.</p>

                @if (! empty($facilities))
                    <ul class="grid grid-cols-1 gap-gutter-md pt-gutter-xs sm:grid-cols-2">
                        @foreach ($facilities as $facility)
                            <x-public.facility-card :facility="$facility" variant="mini" />
                        @endforeach
                    </ul>
                @else
                    <p class="rounded border border-dashed border-outline-variant bg-surface-container-lowest p-gutter-md font-body text-body-sm text-on-surface-variant">Belum ada data fasilitas.</p>
                @endif

                <div>
                    <a href="{{ route('fasilitas') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:underline">
                        <span>Lihat Semua Fasilitas</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest">
                    @if (! empty($facilities[0]['image']))
                        <img src="{{ asset($facilities[0]['image']) }}" alt="{{ $facilities[0]['image_alt'] ?? $facilities[0]['name'] }}" class="h-72 w-full object-cover lg:h-96" loading="lazy" width="1376" height="768">
                    @else
                        <div class="flex h-72 w-full items-center justify-center bg-primary-container text-on-primary-container lg:h-96">
                            <span class="material-symbols-outlined text-[64px]" aria-hidden="true">warehouse</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Produk Unggulan --}}
    <section class="border-b border-outline-variant bg-surface py-gutter-xl lg:py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-lg px-gutter-md lg:px-page-margin">
            <x-public.section-heading
                eyebrow="Unit Usaha Kampus"
                title="Produk Unggulan Kampus"
                action-label="Lihat Semua Produk"
                :action-url="route('produk.index')"
                action-style="button"
            />

            @if (! empty($featuredProducts))
                <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredProducts as $product)
                        <x-public.product-card :product="$product" :compact="true" />
                    @endforeach
                </div>
            @else
                <p class="rounded-md border border-dashed border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada produk unggulan yang terbit.</p>
            @endif
        </div>
    </section>

    {{-- 7. Testimoni --}}
    <section class="bg-surface-container-low py-gutter-xl lg:py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-lg px-gutter-md lg:px-page-margin">
            <x-public.section-heading
                eyebrow="Suara Sivitas & Mitra"
                title="Dipercaya Mahasiswa, Orang Tua, dan Mitra"
                align="center"
            />

            @if (! empty($testimonials))
                <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <blockquote class="flex h-full flex-col justify-between gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg">
                            <p class="font-body text-body-md text-on-surface text-pretty">{{ $testimonial['quote'] }}</p>
                            <footer>
                                <p class="font-title text-title-md text-on-surface">{{ $testimonial['name'] }}</p>
                                <p class="font-body text-body-sm text-on-surface-variant">{{ $testimonial['role'] }}</p>
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            @else
                <p class="rounded-md border border-dashed border-outline-variant bg-surface-container-lowest px-gutter-lg py-gutter-xl text-center font-body text-body-md text-on-surface-variant">Belum ada testimoni yang ditambahkan.</p>
            @endif
        </div>
    </section>
@endsection
