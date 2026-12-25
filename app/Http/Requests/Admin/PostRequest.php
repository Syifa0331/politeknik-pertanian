<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ValidatesImage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    use ValidatesImage;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['berita', 'pengumuman'])],
            'title' => ['required', 'string', 'max:200'],
            'category' => ['nullable', 'string', 'max:60'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'image' => $this->imageRules(),
            'image_alt' => ['nullable', 'string', 'max:255'],
            'author_name' => ['nullable', 'string', 'max:120'],
            'published_at' => ['nullable', 'date'],
            'status' => ['nullable', Rule::in(['terbit', 'draf'])],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge($this->imageMessages(), [
            'type.required' => 'Jenis konten wajib dipilih.',
            'type.in' => 'Jenis konten tidak valid.',
            'title.required' => 'Judul wajib diisi.',
            'title.max' => 'Judul maksimal 200 karakter.',
            'body.required' => 'Isi konten wajib diisi.',
            'published_at.date' => 'Tanggal publikasi tidak valid.',
            'status.in' => 'Status publikasi tidak valid.',
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul',
            'category' => 'kategori',
            'excerpt' => 'ringkasan',
            'body' => 'isi konten',
            'image' => 'gambar',
            'image_alt' => 'teks alternatif gambar',
            'author_name' => 'nama penulis',
            'published_at' => 'tanggal publikasi',
            'status' => 'status publikasi',
        ];
    }
}
