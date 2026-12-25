<?php

namespace App\Http\Requests\Admin\Concerns;

/**
 * Aturan dan pesan validasi unggahan gambar yang sama untuk seluruh modul admin.
 */
trait ValidatesImage
{
    /**
     * @return list<string>
     */
    protected function imageRules(bool $required = false): array
    {
        return [
            $required ? 'required' : 'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function imageMessages(): array
    {
        return [
            'image.required' => 'Gambar wajib diunggah.',
            'image.image' => 'Berkas yang diunggah harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'image.uploaded' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
