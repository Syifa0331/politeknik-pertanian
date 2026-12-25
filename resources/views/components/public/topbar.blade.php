@props(['site'])

<div class="border-b border-on-primary/15 bg-primary text-on-primary">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-gutter-sm px-gutter-md py-2 lg:px-page-margin">
        <p class="font-body text-body-sm text-on-primary">{{ $site['topbar'] }}</p>

        <div class="hidden items-center gap-gutter-md sm:flex">
            <a href="{{ $site['links']['siakad'] }}" class="font-label text-label-sm text-on-primary transition-colors duration-150 hover:text-secondary-container">SIAKAD</a>
            <a href="{{ $site['links']['pmb'] }}" class="font-label text-label-sm text-on-primary transition-colors duration-150 hover:text-secondary-container">PMB Online</a>
            <a href="{{ $site['links']['admin'] }}" class="rounded bg-accent px-2 py-0.5 font-label text-label-sm text-on-accent transition-colors duration-150 hover:bg-secondary-container">Portal Admin</a>
        </div>
    </div>
</div>
