@props(['product', 'compact' => false])

<article {{ $attributes->merge(['class' => 'flex h-full flex-col justify-between overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest']) }}>
    @if (! empty($product['image']))
        <img src="{{ asset($product['image']) }}" alt="{{ $product['image_alt'] ?? $product['name'] }}" class="{{ $compact ? 'h-44' : 'h-48' }} w-full border-b border-outline-variant object-cover" loading="lazy">
    @else
        <div class="flex h-48 items-center justify-center border-b border-outline-variant bg-surface-container text-on-surface-variant">
            <span class="material-symbols-outlined text-[48px]" aria-hidden="true">inventory_2</span>
        </div>
    @endif

    <div class="{{ $compact ? 'p-gutter-md' : 'p-gutter-lg' }} flex flex-1 flex-col gap-gutter-sm">
        <div class="flex items-start justify-between gap-gutter-sm">
            <div class="min-w-0">
                <p class="font-label text-label-sm text-on-surface-variant">{{ $product['business_unit'] }}</p>
                <h3 class="{{ $compact ? 'text-title-md' : 'text-title-lg' }} font-title text-on-surface">
                    <a href="{{ route('produk.detail', $product['slug']) }}" class="transition-colors duration-150 hover:text-primary">{{ $product['name'] }}</a>
                </h3>
            </div>

            <span class="shrink-0 rounded-full px-gutter-sm py-1 font-label text-label-sm {{ $product['availability'] === 'tersedia' ? 'bg-success-container text-on-success-container' : 'bg-error-container text-on-error-container' }}">
                {{ $product['availability_label'] }}
            </span>
        </div>

        <p class="font-title text-title-md text-primary tabular-nums">{{ $product['price_unit'] }}</p>
    </div>

    <div class="{{ $compact ? 'px-gutter-md pb-gutter-md' : 'px-gutter-lg pb-gutter-lg' }} flex items-center justify-between border-t border-outline-variant pt-gutter-sm">
        <span class="font-body text-body-sm text-on-surface-variant">{{ $product['category_label'] }}</span>
        <a href="{{ route('produk.detail', $product['slug']) }}" class="font-label text-label-lg text-primary hover:underline">{{ $compact ? 'Detail' : 'Lihat Detail' }}</a>
    </div>
</article>
