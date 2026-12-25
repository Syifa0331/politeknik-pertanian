@props([
    'name',
    'label',
    'checked' => false,
    'help' => null,
])

@php
    $id = 'field-'.preg_replace('/[^a-z0-9]+/i', '-', $name);
    $isChecked = (bool) old($name, $checked);
@endphp

<div class="flex flex-col gap-1">
    <input type="hidden" name="{{ $name }}" value="0">

    <label for="{{ $id }}" class="inline-flex cursor-pointer items-start gap-2.5 font-body text-body-sm text-on-surface">
        <input
            id="{{ $id }}"
            type="checkbox"
            name="{{ $name }}"
            value="1"
            class="mt-1 h-4 w-4 shrink-0 rounded border-outline text-primary focus:ring-primary"
            @checked($isChecked)
        >
        <span>
            {{ $label }}
            @if ($help)
                <span class="block font-body text-[13px] leading-5 text-on-surface-variant">{{ $help }}</span>
            @endif
        </span>
    </label>

    @error($name)
        <p class="font-body text-[13px] leading-5 text-error">{{ $message }}</p>
    @enderror
</div>
