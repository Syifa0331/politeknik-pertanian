<?php

namespace App\Enums;

enum PostType: string
{
    case Berita = 'berita';
    case Pengumuman = 'pengumuman';

    public function label(): string
    {
        return match ($this) {
            self::Berita => 'Berita',
            self::Pengumuman => 'Pengumuman',
        };
    }
}
