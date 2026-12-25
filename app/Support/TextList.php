<?php

namespace App\Support;

/**
 * Mengubah isian textarea multi-baris (atau array) menjadi daftar teks bersih.
 */
class TextList
{
    /**
     * @return list<string>
     */
    public static function lines(mixed $value): array
    {
        if (is_array($value)) {
            $items = $value;
        } else {
            $items = preg_split('/\R+/', (string) ($value ?? '')) ?: [];
        }

        $cleaned = array_map(
            static fn (mixed $item): string => trim((string) $item),
            $items
        );

        return array_values(array_filter($cleaned, static fn (string $item): bool => $item !== ''));
    }
}
