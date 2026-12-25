@props(['program', 'variant' => 'compact'])

@if ($variant === 'compact')
    <a href="{{ route('program-studi') }}#{{ $program['slug'] }}" class="flex h-full flex-col justify-between gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg transition-colors duration-150 hover:border-primary hover:bg-surface-container-low">
        <div class="flex flex-col gap-gutter-xs">
            <span class="material-symbols-outlined text-headline-lg text-primary" aria-hidden="true">{{ $program['icon'] }}</span>
            <h3 class="font-title text-title-lg text-on-surface">{{ $program['degree'] }} {{ $program['name'] }}</h3>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $program['short'] }}</p>
        </div>
        <span class="font-label text-label-sm text-secondary">Akreditasi {{ $program['accreditation'] }}</span>
    </a>
@elseif ($variant === 'detail')
    <article class="flex h-full flex-col gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <span class="rounded-full bg-primary-container px-3 py-1 font-label text-label-sm text-on-primary-container">{{ $program['degree_label'] }}</span>
            <span class="font-label text-label-sm text-secondary">Akreditasi {{ $program['accreditation'] }}</span>
        </div>
        <h3 class="font-title text-title-lg text-on-surface">{{ $program['name'] }}</h3>
        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $program['description'] }}</p>
    </article>
@else
    <article id="{{ $program['slug'] }}" class="flex h-full scroll-mt-28 flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg lg:p-gutter-xl">
        <div class="flex flex-wrap items-start justify-between gap-gutter-md">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded bg-primary-container text-on-primary-container">
                <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">{{ $program['icon'] }}</span>
            </span>
            <div class="flex flex-wrap items-center justify-end gap-gutter-xs">
                <span class="rounded-full bg-primary-container px-3 py-1 font-label text-label-sm text-on-primary-container">{{ $program['degree_label'] }}</span>
                <span class="rounded-full bg-secondary-container px-3 py-1 font-label text-label-sm text-on-secondary-container">Akreditasi {{ $program['accreditation'] }}</span>
            </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-primary">{{ $program['name'] }}</h2>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $program['description'] }}</p>
        </div>

        <div class="border-t border-outline-variant pt-gutter-md">
            <h3 class="font-label text-label-sm uppercase tracking-wider text-secondary">Kompetensi Lulusan</h3>
            <ul class="mt-gutter-sm flex flex-col gap-gutter-xs">
                @foreach ($program['competencies'] as $competency)
                    <li class="flex items-start gap-gutter-sm font-body text-body-md text-on-surface">
                        <span class="material-symbols-outlined mt-0.5 text-title-md text-primary" aria-hidden="true">check_circle</span>
                        <span>{{ $competency }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </article>
@endif
