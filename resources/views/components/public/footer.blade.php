@props(['site', 'variant' => 'full'])

<footer id="sistem-informasi" class="border-t border-on-nav-surface/15 bg-nav-surface text-on-nav-surface">
    @if ($variant === 'compact')
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-gutter-md px-gutter-md py-gutter-lg lg:px-page-margin">
            <p class="font-body text-body-sm text-on-primary/80">{{ $site['copyright'] }}</p>

            <nav class="flex flex-wrap items-center gap-x-gutter-md gap-y-gutter-xs font-body text-body-sm text-on-primary/85" aria-label="Tautan Footer">
                <a href="{{ $site['links']['siakad'] }}" class="transition-colors duration-150 hover:text-accent">SIAKAD</a>
                <a href="{{ $site['links']['pmb'] }}" class="transition-colors duration-150 hover:text-accent">PMB Online</a>
                <a href="{{ route('produk.index') }}" class="transition-colors duration-150 hover:text-accent">Katalog Produk</a>
                <a href="{{ route('beranda') }}" class="transition-colors duration-150 hover:text-accent">Beranda</a>
                <a href="{{ $site['links']['admin'] }}" class="transition-colors duration-150 hover:text-accent">Portal Admin</a>
            </nav>
        </div>
    @else
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-gutter-xl px-gutter-md py-gutter-xl lg:grid-cols-4 lg:px-page-margin">
            <div class="flex flex-col gap-gutter-sm">
                <h3 class="font-headline text-title-lg text-on-primary">{{ $site['name'] }}</h3>
                <p class="font-body text-body-sm text-on-primary/80 text-pretty">{{ $site['address'] }}</p>
                <p class="font-body text-body-sm text-on-primary/80 tabular-nums">Telp: {{ $site['phone'] }}</p>
                <p class="font-body text-body-sm text-on-primary/80">
                    <a href="mailto:{{ $site['email'] }}" class="transition-colors duration-150 hover:text-accent">{{ $site['email'] }}</a>
                </p>
            </div>

            @foreach ($site['footer_groups'] as $group)
                <div class="flex flex-col gap-gutter-sm">
                    <h4 class="font-title text-title-md text-secondary-container">{{ $group['title'] }}</h4>
                    <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-on-primary/85">
                        @foreach ($group['links'] as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="transition-colors duration-150 hover:text-accent">{{ $link['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <div class="border-t border-on-primary/15">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-gutter-sm px-gutter-md py-gutter-md lg:px-page-margin">
                <p class="font-body text-body-sm text-on-primary/75">{{ $site['copyright'] }}</p>
                <p class="font-body text-body-sm text-on-primary/75">{{ $site['wa_note'] }}</p>
            </div>
        </div>
    @endif
</footer>
