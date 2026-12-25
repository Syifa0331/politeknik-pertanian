@props(['post'])

<article {{ $attributes->merge(['class' => 'flex h-full flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest']) }}>
    @if (! empty($post['image']))
        <img src="{{ asset($post['image']) }}" alt="{{ $post['image_alt'] ?? $post['title'] }}" class="h-44 w-full border-b border-outline-variant object-cover" loading="lazy">
    @endif

    <div class="flex flex-1 flex-col justify-between gap-gutter-sm p-gutter-lg">
        <div class="flex flex-col gap-gutter-xs">
            <p class="font-label text-label-sm text-secondary tabular-nums">{{ $post['published_label'] }} &bull; {{ $post['category'] }}</p>

            <h3 class="font-title text-title-lg text-on-surface">
                <a href="{{ $post['url'] }}" class="transition-colors duration-150 hover:text-primary">{{ $post['title'] }}</a>
            </h3>

            <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $post['excerpt'] }}</p>
        </div>

        <a href="{{ $post['url'] }}" class="inline-flex items-center gap-gutter-xs pt-gutter-xs font-label text-label-lg text-primary hover:underline" aria-label="Baca artikel: {{ $post['title'] }}">
            Baca Artikel
        </a>
    </div>
</article>
