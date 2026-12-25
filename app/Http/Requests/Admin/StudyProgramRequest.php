<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:150'],
            'degree' => ['required', Rule::in(['D3', 'D4'])],
            'accreditation' => ['required', 'string', 'max:50'],
            'icon' => ['nullable', 'string', 'max:50'],
            'summary' => ['nullable', 'string'],
            'description' => ['required', 'string'],
            'competencies' => ['nullable'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'name.max' => 'Nama program studi maksimal 150 karakter.',
            'degree.required' => 'Jenjang wajib dipilih.',
            'degree.in' => 'Jenjang harus D3 atau D4.',
            'accreditation.required' => 'Akreditasi wajib diisi.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
            'sort_order.integer' => 'Urutan harus berupa angka bulat.',
        ];
    }
}
