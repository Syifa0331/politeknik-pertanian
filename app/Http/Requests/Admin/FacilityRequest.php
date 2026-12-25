<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ValidatesImage;
use Illuminate\Foundation\Http\FormRequest;

class FacilityRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:150'],
            'icon' => ['nullable', 'string', 'max:50'],
            'summary' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => $this->imageRules(),
            'remove_image' => ['nullable', 'boolean'],
            'specs' => ['nullable'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge($this->imageMessages(), [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'name.max' => 'Nama fasilitas maksimal 150 karakter.',
            'description.required' => 'Deskripsi fasilitas wajib diisi.',
            'sort_order.integer' => 'Urutan harus berupa angka bulat.',
        ]);
    }
}
