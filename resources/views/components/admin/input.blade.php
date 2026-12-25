@props([
    'name',
    'label',
    'value' => '',
    'type' => 'text',
    'required' => false,
    'placeholder' => '',
    'help' => null,
    'min' => null,
    'max' => null,
    'step' => null,
    'maxlength' => null,
    'inputmode' => null,
    'autocomplete' => null,
    'list' => null,
    'bindOld' => true,
])

@php
    $id = 'field-'.preg_replace('/[^a-z0-9]+/i', '-', $name);
    $hasError = $errors->has($name);
    $fieldValue = $bindOld ? old($name, $value) : $value;
@endphp

<div class="flex flex-col gap-1.5">
    <label for="{{ $id }}" class="font-label text-label-lg text-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </label>

    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $fieldValue }}"
        @if ($required) required @endif
        @if ($placeholder !== '') placeholder="{{ $placeholder }}" @endif
        @if ($min !== null) min="{{ $min }}" @endif
        @if ($max !== null) max="{{ $max }}" @endif
        @if ($step !== null) step="{{ $step }}" @endif
        @if ($maxlength !== null) maxlength="{{ $maxlength }}" @endif
        @if ($inputmode !== null) inputmode="{{ $inputmode }}" @endif
        @if ($autocomplete !== null) autocomplete="{{ $autocomplete }}" @endif
        @if ($list !== null) list="{{ $list }}" @endif
        @class([
            'w-full rounded border bg-surface-container-lowest px-3 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/20',
            'border-error focus:border-error' => $hasError,
            'border-outline focus:border-primary' => ! $hasError,
        ])
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
    >

    @if ($help && ! $hasError)
        <p class="font-body text-[13px] leading-5 text-on-surface-variant">{{ $help }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="font-body text-[13px] leading-5 text-error">{{ $message }}</p>
    @enderror
</div>
