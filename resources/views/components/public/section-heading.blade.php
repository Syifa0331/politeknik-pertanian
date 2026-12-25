@props([
    'eyebrow' => null,
    'title',
    'actionLabel' => null,
    'actionUrl' => null,
    'actionStyle' => 'link',
    'align' => 'left',
    'bordered' => false,
    'size' => 'lg',
])

@php
    $isCenter = $align === 'center';
@endphp

<div {{ $attributes->merge([
    'class' => $isCenter
        ? 'mx-auto flex max-w-2xl flex-col items-center gap-gutter-xs text-center'
        : 'flex flex-wrap items-end justify-between gap-gutter-md',
]) }}>
    <div @class([
        'flex flex-col gap-gutter-xs',
        'w-full border-b border-outline-variant pb-gutter-sm' => $bordered && ! $isCenter,
    ])>
        @if ($eyebrow)
            <span class="font-label text-label-sm uppercase tracking-wider text-secondary">{{ $eyebrow }}</span>
        @endif

        <h2 class="font-headline {{ $size === 'md' ? 'text-headline-md' : 'text-headline-lg-mobile lg:text-headline-lg' }} text-primary text-balance">{{ $title }}</h2>
    </div>

    @if ($actionLabel && $actionUrl)
        @if ($actionStyle === 'button')
            <a href="{{ $actionUrl }}" class="inline-flex shrink-0 items-center justify-center gap-gutter-xs rounded border border-primary bg-surface-container-lowest px-gutter-md py-2.5 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary-container">
                <span>{{ $actionLabel }}</span>
            </a>
        @else
            <a href="{{ $actionUrl }}" class="inline-flex shrink-0 items-center gap-gutter-xs font-label text-label-lg text-primary hover:underline">
                <span>{{ $actionLabel }}</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        @endif
    @endif
</div>
