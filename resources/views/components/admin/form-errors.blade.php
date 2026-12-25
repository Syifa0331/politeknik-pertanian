@if ($errors->any())
    <div class="rounded border border-error/30 bg-error-container px-gutter-md py-gutter-sm text-on-error-container" role="alert">
        <p class="font-label text-label-lg">Periksa kembali isian berikut:</p>
        <ul class="mt-1 list-disc space-y-0.5 pl-5 font-body text-[13px] leading-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
