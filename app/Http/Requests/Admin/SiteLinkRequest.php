<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SiteLinkRequest extends FormRequest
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
            'group_name' => ['required', 'string', 'max:100'],
            'label' => ['required', 'string', 'max:150'],
            'url' => ['required', 'string', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'group_name.required' => 'Nama grup tautan wajib diisi.',
            'group_name.max' => 'Nama grup maksimal 100 karakter.',
            'label.required' => 'Label tautan wajib diisi.',
            'label.max' => 'Label tautan maksimal 150 karakter.',
            'url.required' => 'URL tautan wajib diisi.',
            'url.max' => 'URL tautan maksimal 2048 karakter.',
            'sort_order.integer' => 'Urutan harus berupa angka bulat.',
        ];
    }
}
