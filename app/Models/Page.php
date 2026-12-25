<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory, HasImageUrl, HasUniqueSlug;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'content',
        'image',
        'meta',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function slugSourceColumn(): string
    {
        return 'title';
    }

    /**
     * Slug halaman hanya dibuat otomatis saat halaman baru dibuat.
     * Saat judul diubah, slug tetap dipertahankan agar tautan dan halaman sistem
     * (profil, sambutan-direktur, visi-misi) tidak berubah.
     */
    public static function bootHasUniqueSlug(): void
    {
        static::creating(function (Page $page): void {
            if (blank($page->slug)) {
                $page->slug = $page->generateUniqueSlug((string) $page->title);
            }
        });
    }
}
