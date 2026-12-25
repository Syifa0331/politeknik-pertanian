@props(['facility', 'variant' => 'photo'])

@if ($variant === 'mini')
    <li class="flex items-start gap-gutter-sm rounded border border-outline-variant bg-surface-container-lowest p-gutter-md">
        <span class="material-symbols-outlined shrink-0 text-primary" aria-hidden="true">{{ $facility['icon'] }}</span>
        <div>
            <h3 class="font-title text-title-md text-on-surface">{{ $facility['name'] }}</h3>
            <p class="font-body text-body-sm text-on-surface-variant">{{ $facility['short'] }}</p>
        </div>
    </li>
@elseif ($variant === 'photo')
    <article class="flex h-full flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest">
        @if (! empty($facility['image']))
            <img src="{{ asset($facility['image']) }}" alt="{{ $facility['image_alt'] ?? $facility['name'] }}" class="h-48 w-full border-b border-outline-variant object-cover" loading="lazy">
        @else
            <div class="flex h-48 items-center justify-center border-b border-outline-variant bg-primary-container text-on-primary-container">
                <span class="material-symbols-outlined text-[48px]" aria-hidden="true">{{ $facility['icon'] }}</span>
            </div>
        @endif

        <div class="flex flex-1 flex-col gap-gutter-xs p-gutter-lg">
            <h3 class="font-title text-title-lg text-on-surface">{{ $facility['name'] }}</h3>
            <p class="font-body text-body-sm text-on-surface-variant text-pretty">{{ $facility['description'] }}</p>
        </div>
    </article>
@else
    <article class="flex h-full flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest">
        @if (! empty($facility['image']))
            <img src="{{ asset($facility['image']) }}" alt="{{ $facility['image_alt'] ?? $facility['name'] }}" class="h-48 w-full border-b border-outline-variant object-cover" loading="lazy">
        @else
            <div class="flex h-48 items-center justify-center border-b border-outline-variant bg-primary-container text-on-primary-container">
                <span class="material-symbols-outlined text-[56px]" aria-hidden="true">{{ $facility['icon'] }}</span>
            </div>
        @endif

        <div class="flex flex-1 flex-col gap-gutter-sm p-gutter-lg">
            <div class="flex items-start gap-gutter-sm">
                @if (! empty($facility['image']))
                    <span class="material-symbols-outlined shrink-0 text-primary" aria-hidden="true">{{ $facility['icon'] }}</span>
                @endif
                <h2 class="font-title text-title-lg text-on-surface">{{ $facility['name'] }}</h2>
            </div>

            <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $facility['description'] }}</p>

            <ul class="mt-auto flex flex-wrap gap-gutter-xs pt-gutter-sm">
                @foreach ($facility['specs'] as $spec)
                    <li class="rounded-full bg-surface-container-low px-3 py-1 font-label text-label-sm text-on-surface-variant">{{ $spec }}</li>
                @endforeach
            </ul>
        </div>
    </article>
@endif
