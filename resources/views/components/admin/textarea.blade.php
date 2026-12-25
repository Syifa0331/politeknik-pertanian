@props([
    'name',
    'label',
    'value' => '',
    'rows' => 4,
    'required' => false,
    'placeholder' => '',
    'help' => null,
    'maxlength' => null,
])

@php
    $id = 'field-'.preg_replace('/[^a-z0-9]+/i', '-', $name);
    $hasError = $errors->has($name);
    $fieldValue = old($name, $value);
@endphp

<div class="flex flex-col gap-1.5">
    <label for="{{ $id }}" class="font-label text-label-lg text-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </label>

    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if ($required) required @endif
        @if ($placeholder !== '') placeholder="{{ $placeholder }}" @endif
        @if ($maxlength !== null) maxlength="{{ $maxlength }}" @endif
        @class([
            'w-full rounded border bg-surface-container-lowest px-3 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/20',
            'border-error focus:border-error' => $hasError,
            'border-outline focus:border-primary' => ! $hasError,
        ])
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
    >{{ $fieldValue }}</textarea>

    @if ($help && ! $hasError)
        <p class="font-body text-[13px] leading-5 text-on-surface-variant">{{ $help }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="font-body text-[13px] leading-5 text-error">{{ $message }}</p>
    @enderror
</div>
