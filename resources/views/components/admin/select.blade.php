@props([
    'name',
    'label',
    'options' => [],
    'selected' => null,
    'required' => false,
    'help' => null,
    'placeholder' => null,
])

@php
    $id = 'field-'.preg_replace('/[^a-z0-9]+/i', '-', $name);
    $hasError = $errors->has($name);
    $current = (string) old($name, $selected ?? '');
@endphp

<div class="flex flex-col gap-1.5">
    <label for="{{ $id }}" class="font-label text-label-lg text-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </label>

    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @if ($required) required @endif
        @class([
            'w-full rounded border bg-surface-container-lowest px-3 py-2.5 font-body text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20',
            'border-error focus:border-error' => $hasError,
            'border-outline focus:border-primary' => ! $hasError,
        ])
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
    >
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected($current === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>

    @if ($help && ! $hasError)
        <p class="font-body text-[13px] leading-5 text-on-surface-variant">{{ $help }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="font-body text-[13px] leading-5 text-error">{{ $message }}</p>
    @enderror
</div>
