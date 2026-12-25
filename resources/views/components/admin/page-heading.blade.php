@props([
    'eyebrow',
    'title',
    'description' => null,
])

<div class="flex flex-col gap-gutter-sm border-b border-outline-variant pb-gutter-lg">
    <p class="font-label text-label-sm uppercase tracking-wider text-secondary">{{ $eyebrow }}</p>
    <h1 class="font-headline text-headline-lg-mobile text-primary lg:text-headline-lg">{{ $title }}</h1>
    @if ($description)
        <p class="max-w-3xl font-body text-body-md text-on-surface-variant text-pretty">{{ $description }}</p>
    @endif
</div>
