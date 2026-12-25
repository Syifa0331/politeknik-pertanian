<?php

namespace App\Enums;

use Illuminate\Support\Str;

enum ProductCategory: string
{
    case Pertanian = 'pertanian';
    case Peternakan = 'peternakan';
    case Perikanan = 'perikanan';
    case OlahanPangan = 'olahan pangan';

    public function label(): string
    {
        return match ($this) {
            self::Pertanian => 'Pertanian',
            self::Peternakan => 'Peternakan',
            self::Perikanan => 'Perikanan',
            self::OlahanPangan => 'Olahan Pangan',
        };
    }

    /**
     * Nilai kategori untuk query string filter katalog (mis. "olahan-pangan").
     */
    public function slug(): string
    {
        return Str::slug($this->value);
    }

    public static function fromSlug(string $slug): ?self
    {
        foreach (self::cases() as $category) {
            if ($category->slug() === $slug || $category->value === $slug) {
                return $category;
            }
        }

        return null;
    }
}
