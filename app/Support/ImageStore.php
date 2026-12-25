<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Penyimpanan gambar unggahan admin melalui Storage dengan disk dari konfigurasi
 * (config('filesystems.upload_disk')), bukan path tetap.
 */
class ImageStore
{
    public static function disk(): string
    {
        return (string) config('filesystems.upload_disk', 'public');
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        $path = Storage::disk(self::disk())->putFile($directory, $file);

        if (! is_string($path) || $path === '') {
            throw new \RuntimeException('Gagal menyimpan gambar ke penyimpanan.');
        }

        return $path;
    }

    public static function delete(?string $path): void
    {
        if (self::isStored($path)) {
            Storage::disk(self::disk())->delete((string) $path);
        }
    }

    /**
     * Apakah path merupakan berkas unggahan Storage (bukan URL luar atau aset seed public/images).
     */
    public static function isStored(?string $path): bool
    {
        if (! is_string($path) || trim($path) === '') {
            return false;
        }

        return ! Str::startsWith($path, ['http://', 'https://', 'images/']);
    }

    public static function url(?string $path): ?string
    {
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk(self::disk())->url($path);
    }
}
