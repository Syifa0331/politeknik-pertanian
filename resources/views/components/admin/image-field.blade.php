@props([
    'name' => 'image',
    'label' => 'Foto',
    'current' => null,
    'required' => false,
    'help' => 'Format JPG, PNG, atau WebP. Maksimal 2 MB.',
    'removable' => true,
])

@php
    $id = 'field-'.preg_replace('/[^a-z0-9]+/i', '-', $name);
    $hasError = $errors->has($name);
@endphp

<div
    class="flex flex-col gap-1.5"
    x-data="{
        preview: @js($current),
        fileName: '',
        setFile(file) {
            if (!file) return;
            this.fileName = file.name;
            const reader = new FileReader();
            reader.onload = (event) => { this.preview = event.target.result; };
            reader.readAsDataURL(file);
        }
    }"
>
    <span class="font-label text-label-lg text-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </span>

    <div
        class="flex flex-col items-center justify-center gap-2 rounded-md border-2 border-dashed px-4 py-5 text-center transition-colors {{ $hasError ? 'border-error bg-error-container/30' : 'border-outline-variant bg-surface-container-low hover:border-primary' }}"
        @dragover.prevent
        @drop.prevent="const files = $event.dataTransfer.files; if (files.length) { $refs.input.files = files; setFile(files[0]); }"
    >
        <template x-if="preview">
            <img :src="preview" alt="Pratinjau gambar" class="h-36 w-full rounded object-cover">
        </template>

        <span class="material-symbols-outlined text-[32px] text-primary" aria-hidden="true" x-show="!preview">cloud_upload</span>
        <p class="font-label text-label-lg text-on-surface">Pilih atau seret gambar</p>
        <p class="font-body text-[13px] leading-5 text-on-surface-variant" x-show="!fileName">{{ $help }}</p>
        <p class="font-body text-[13px] leading-5 text-primary" x-show="fileName" x-text="fileName"></p>

        <label for="{{ $id }}" class="mt-1 inline-flex cursor-pointer items-center rounded border border-outline-variant bg-surface-container-lowest px-gutter-md py-2 font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low">
            Pilih Berkas
        </label>
        <input
            id="{{ $id }}"
            x-ref="input"
            type="file"
            name="{{ $name }}"
            accept="image/jpeg,image/png,image/webp"
            class="sr-only"
            @change="setFile($event.target.files[0])"
        >
    </div>

    @if ($current && $removable)
        <input type="hidden" name="remove_image" value="0">
        <label class="inline-flex items-center gap-2 font-body text-[13px] leading-5 text-on-surface-variant">
            <input
                type="checkbox"
                name="remove_image"
                value="1"
                class="h-4 w-4 rounded border-outline text-primary focus:ring-primary"
                @checked(old('remove_image'))
            >
            Hapus gambar saat ini
        </label>
    @endif

    @error($name)
        <p class="font-body text-[13px] leading-5 text-error">{{ $message }}</p>
    @enderror
</div>
