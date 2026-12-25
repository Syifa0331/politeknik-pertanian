@props(['eyebrow', 'title', 'description' => null])

<section class="border-b border-outline-variant bg-primary py-gutter-xl text-on-primary">
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-sm px-gutter-md lg:px-page-margin">
        <span class="inline-flex items-center self-start rounded-full bg-accent px-gutter-sm py-1 font-label text-label-sm uppercase tracking-wider text-on-accent">{{ $eyebrow }}</span>

        <h1 class="font-headline text-display-lg-mobile text-on-primary text-balance lg:text-display-lg">{{ $title }}</h1>

        @if ($description)
            <p class="max-w-prose font-body text-body-lg text-on-primary text-pretty">{{ $description }}</p>
        @endif
    </div>
</section>
