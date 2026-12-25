<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ValidatesImage;
use App\Models\Page;
use App\Support\TextList;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PageRequest extends FormRequest
{
    use ValidatesImage;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Slug halaman yang sedang dikelola (menentukan field wajib).
     */
    protected function contextSlug(): ?string
    {
        $page = $this->route('page');

        if ($page instanceof Page) {
            return $page->slug;
        }

        if ($this->routeIs('admin.sambutan.*')) {
            return 'sambutan-direktur';
        }

        if ($this->routeIs('admin.visi-misi.*')) {
            return 'visi-misi';
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $slug = $this->contextSlug();
        $isSambutan = $slug === 'sambutan-direktur';
        $isVisiMisi = $slug === 'visi-misi';

        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => [$isSambutan ? 'required' : 'nullable', 'string'],
            'image' => $this->imageRules(),
            'remove_image' => ['nullable', 'boolean'],
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'vision_label' => ['nullable', 'string', 'max:255'],
            'vision_title' => [$isVisiMisi ? 'required' : 'nullable', 'string', 'max:255'],
            'vision_description' => [$isVisiMisi ? 'required' : 'nullable', 'string'],
            'mission_label' => ['nullable', 'string', 'max:255'],
            'mission_title' => ['nullable', 'string', 'max:255'],
            'missions' => ['nullable'],
            'name' => [$isSambutan ? 'required' : 'nullable', 'string', 'max:255'],
            'role' => [$isSambutan ? 'required' : 'nullable', 'string', 'max:255'],
            'image_alt' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->contextSlug() !== 'visi-misi') {
                    return;
                }

                if (TextList::lines($this->input('missions')) === []) {
                    $validator->errors()->add('missions', 'Misi wajib diisi minimal satu poin.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge($this->imageMessages(), [
            'title.required' => 'Judul wajib diisi.',
            'title.max' => 'Judul maksimal 255 karakter.',
            'content.required' => 'Isi sambutan wajib diisi.',
            'vision_title.required' => 'Judul visi wajib diisi.',
            'vision_description.required' => 'Deskripsi visi wajib diisi.',
            'name.required' => 'Nama direktur wajib diisi.',
            'role.required' => 'Jabatan direktur wajib diisi.',
        ]);
    }
}
