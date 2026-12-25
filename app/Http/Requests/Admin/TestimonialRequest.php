<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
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
            'quote' => ['required', 'string'],
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:150'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'quote.required' => 'Kutipan testimoni wajib diisi.',
            'name.required' => 'Nama pemberi testimoni wajib diisi.',
            'name.max' => 'Nama maksimal 120 karakter.',
            'role.required' => 'Peran atau keterangan wajib diisi.',
            'role.max' => 'Peran maksimal 150 karakter.',
            'sort_order.integer' => 'Urutan harus berupa angka bulat.',
        ];
    }
}
