@php
    $sidebarUser = auth()->user();
    $words = preg_split('/\s+/', trim((string) $sidebarUser?->name)) ?: [];
    $initials = collect($words)
        ->filter()
        ->take(2)
        ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('') ?: 'A';

    $postParam = request()->route('post');
    $currentPostType = $postParam instanceof \App\Models\Post
        ? $postParam->type->value
        : (string) request()->query('type', 'berita');

    $isAdmin = (bool) $sidebarUser?->isAdmin();

    $navGroups = [
        [
            'title' => 'Menu Utama',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'icon' => 'dashboard',
                    'url' => route('admin.dashboard'),
                    'active' => request()->routeIs('admin.dashboard'),
                ],
            ],
        ],
        [
            'title' => 'Editorial',
            'items' => [
                [
                    'label' => 'Berita',
                    'icon' => 'newspaper',
                    'url' => route('admin.posts.index', ['type' => 'berita']),
                    'active' => request()->routeIs('admin.posts.*') && $currentPostType !== 'pengumuman',
                ],
                [
                    'label' => 'Pengumuman',
                    'icon' => 'campaign',
                    'url' => route('admin.posts.index', ['type' => 'pengumuman']),
                    'active' => request()->routeIs('admin.posts.*') && $currentPostType === 'pengumuman',
                ],
            ],
        ],
    ];

    if ($isAdmin) {
        $navGroups[] = [
            'title' => 'Konten Institusi',
            'items' => [
                [
                    'label' => 'Hero Slide',
                    'icon' => 'view_carousel',
                    'url' => route('admin.hero-slides.index'),
                    'active' => request()->routeIs('admin.hero-slides.*'),
                ],
                [
                    'label' => 'Sambutan Direktur',
                    'icon' => 'record_voice_over',
                    'url' => route('admin.sambutan.edit'),
                    'active' => request()->routeIs('admin.sambutan.*'),
                ],
                [
                    'label' => 'Visi & Misi',
                    'icon' => 'flag',
                    'url' => route('admin.visi-misi.edit'),
                    'active' => request()->routeIs('admin.visi-misi.*'),
                ],
                [
                    'label' => 'Halaman',
                    'icon' => 'description',
                    'url' => route('admin.pages.index'),
                    'active' => request()->routeIs('admin.pages.*'),
                ],
                [
                    'label' => 'Program Studi',
                    'icon' => 'school',
                    'url' => route('admin.study-programs.index'),
                    'active' => request()->routeIs('admin.study-programs.*'),
                ],
                [
                    'label' => 'Fasilitas',
                    'icon' => 'warehouse',
                    'url' => route('admin.facilities.index'),
                    'active' => request()->routeIs('admin.facilities.*'),
                ],
                [
                    'label' => 'Testimoni',
                    'icon' => 'format_quote',
                    'url' => route('admin.testimonials.index'),
                    'active' => request()->routeIs('admin.testimonials.*'),
                ],
                [
                    'label' => 'Tautan Situs',
                    'icon' => 'link',
                    'url' => route('admin.site-links.index'),
                    'active' => request()->routeIs('admin.site-links.*'),
                ],
            ],
        ];

        $navGroups[] = [
            'title' => 'Unit Usaha',
            'items' => [
                [
                    'label' => 'Produk',
                    'icon' => 'inventory_2',
                    'url' => route('admin.products.index'),
                    'active' => request()->routeIs('admin.products.*'),
                ],
            ],
        ];

        $navGroups[] = [
            'title' => 'Administrasi',
            'items' => [
                [
                    'label' => 'Manajemen Pengguna',
                    'icon' => 'manage_accounts',
                    'url' => route('admin.users.index'),
                    'active' => request()->routeIs('admin.users.*'),
                ],
            ],
        ];
    }
@endphp

<div class="flex h-full min-h-0 flex-1 flex-col justify-between">
    <div class="flex flex-col gap-gutter-lg p-gutter-lg">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm" aria-label="Dashboard Portal Admin Politeknik Pertanian Nusantara">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-accent text-on-accent">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">agriculture</span>
            </span>
            <span class="flex min-w-0 flex-col">
                <span class="truncate font-headline text-title-md leading-tight text-on-primary">Politani Nusantara</span>
                <span class="truncate font-body text-body-sm text-on-primary/75">Portal Admin</span>
            </span>
        </a>

        <nav class="flex flex-col gap-gutter-xs" aria-label="Navigasi Admin">
            @foreach ($navGroups as $group)
                <p class="px-3 pb-1 font-label text-label-sm uppercase tracking-[0.16em] text-on-primary/55 {{ $loop->first ? '' : 'pt-gutter-md' }}">{{ $group['title'] }}</p>

                @foreach ($group['items'] as $item)
                    <a
                        href="{{ $item['url'] }}"
                        class="flex items-center gap-gutter-sm rounded px-3 py-2 font-label text-label-lg transition-colors duration-150 {{ $item['active'] ? 'bg-accent text-on-accent' : 'text-on-nav-surface/85 hover:bg-on-nav-surface/10 hover:text-on-primary' }}"
                        @if ($item['active']) aria-current="page" @endif
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            @endforeach

            <p class="px-3 pb-1 pt-gutter-md font-label text-label-sm uppercase tracking-[0.16em] text-on-primary/55">Tautan Cepat</p>

            <a
                href="{{ route('beranda') }}"
                class="flex items-center gap-gutter-sm rounded px-3 py-2 font-label text-label-lg text-on-nav-surface/85 transition-colors duration-150 hover:bg-on-nav-surface/10 hover:text-on-primary"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                <span>Lihat Situs Publik</span>
                <span class="material-symbols-outlined ml-auto text-body-md text-on-primary/60" aria-hidden="true">open_in_new</span>
            </a>
        </nav>
    </div>

    <div class="border-t border-on-nav-surface/15 p-gutter-lg">
        <div class="flex items-center gap-gutter-sm">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent font-label text-label-lg text-on-accent" aria-hidden="true">{{ $initials }}</span>
            <div class="min-w-0 flex-1">
                <p class="truncate font-label text-label-lg text-on-primary">{{ $sidebarUser?->name }}</p>
                <p class="break-all font-body text-[13px] leading-5 text-on-primary/70">{{ $sidebarUser?->email }}</p>
            </div>
        </div>

        <div class="mt-gutter-sm flex items-center justify-between gap-gutter-sm">
            <span class="inline-flex items-center rounded-full bg-on-nav-surface/15 px-gutter-sm py-0.5 font-label text-label-sm text-secondary-container">
                {{ $sidebarUser?->role?->label() ?? 'Pengguna' }}
            </span>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center gap-gutter-xs rounded border border-on-nav-surface/30 px-3 py-1.5 font-label text-label-sm text-on-primary transition-colors duration-150 hover:border-accent hover:bg-accent hover:text-on-accent"
                >
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</div>
