<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProductAvailability;
use App\Enums\ProductCategory;
use App\Http\Requests\Admin\Concerns\ValidatesImage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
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
            'business_unit' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::enum(ProductCategory::class)],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'availability' => ['required', Rule::enum(ProductAvailability::class)],
            'image' => $this->imageRules(),
            'remove_image' => ['nullable', 'boolean'],
            'whatsapp_number' => ['required', 'string', 'max:30', 'regex:/^62\d+$/'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge($this->imageMessages(), [
            'name.required' => 'Nama produk wajib diisi.',
            'name.max' => 'Nama produk maksimal 150 karakter.',
            'business_unit.required' => 'Unit usaha wajib diisi.',
            'business_unit.max' => 'Nama unit usaha maksimal 150 karakter.',
            'category.required' => 'Kategori wajib dipilih.',
            'category.enum' => 'Kategori harus salah satu dari: pertanian, peternakan, perikanan, olahan pangan.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa bilangan bulat rupiah.',
            'price.min' => 'Harga tidak boleh negatif.',
            'unit.required' => 'Satuan wajib diisi.',
            'unit.max' => 'Satuan maksimal 50 karakter.',
            'availability.required' => 'Ketersediaan wajib dipilih.',
            'availability.enum' => 'Ketersediaan harus tersedia atau habis.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp_number.regex' => 'Nomor WhatsApp harus diawali 62 dan hanya berisi angka.',
            'whatsapp_number.max' => 'Nomor WhatsApp maksimal 30 karakter.',
            'is_featured.boolean' => 'Nilai produk unggulan tidak valid.',
            'is_published.boolean' => 'Nilai status terbit tidak valid.',
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama produk',
            'business_unit' => 'unit usaha',
            'category' => 'kategori',
            'description' => 'deskripsi produk',
            'price' => 'harga',
            'unit' => 'satuan',
            'availability' => 'ketersediaan',
            'image' => 'gambar produk',
            'whatsapp_number' => 'nomor WhatsApp',
            'is_featured' => 'produk unggulan',
            'is_published' => 'status terbit',
        ];
    }
}
