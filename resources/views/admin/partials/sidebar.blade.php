@php
    $sidebarUser = auth()->user();
    $words = preg_split('/\s+/', trim((string) $sidebarUser?->name)) ?: [];
    $initials = collect($words)
        ->filter()
        ->take(2)
        ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('') ?: 'A';

    $mainNav = [
        [
            'label' => 'Dashboard',
            'icon' => 'dashboard',
            'url' => route('admin.dashboard'),
            'active' => request()->routeIs('admin.dashboard'),
        ],
    ];

    if ($sidebarUser?->isAdmin()) {
        $mainNav[] = [
            'label' => 'Manajemen Pengguna',
            'icon' => 'manage_accounts',
            'url' => route('admin.users.index'),
            'active' => request()->routeIs('admin.users.*'),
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
            <p class="px-3 pb-1 font-label text-label-sm uppercase tracking-[0.16em] text-on-primary/55">Menu Utama</p>

            @foreach ($mainNav as $item)
                <a
                    href="{{ $item['url'] }}"
                    class="flex items-center gap-gutter-sm rounded px-3 py-2.5 font-label text-label-lg transition-colors duration-150 {{ $item['active'] ? 'bg-accent text-on-accent' : 'text-on-nav-surface/85 hover:bg-on-nav-surface/10 hover:text-on-primary' }}"
                    @if ($item['active']) aria-current="page" @endif
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            <p class="px-3 pb-1 pt-gutter-md font-label text-label-sm uppercase tracking-[0.16em] text-on-primary/55">Tautan Cepat</p>

            <a
                href="{{ route('beranda') }}"
                class="flex items-center gap-gutter-sm rounded px-3 py-2.5 font-label text-label-lg text-on-nav-surface/85 transition-colors duration-150 hover:bg-on-nav-surface/10 hover:text-on-primary"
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
