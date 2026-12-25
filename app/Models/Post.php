<?php

namespace App\Models;

use App\Enums\PostType;
use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\PostFactory;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, HasImageUrl, HasUniqueSlug;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'slug',
        'category',
        'excerpt',
        'body',
        'image',
        'image_alt',
        'author_name',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => PostType::class,
            'published_at' => 'date',
        ];
    }

    protected function slugSourceColumn(): string
    {
        return 'title';
    }

    /**
     * Pengguna yang membuat postingan ini.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeOfType(Builder $query, PostType $type): Builder
    {
        return $query->where('type', $type->value);
    }

    public function scopeBerita(Builder $query): Builder
    {
        return $query->where('type', PostType::Berita->value);
    }

    public function scopePengumuman(Builder $query): Builder
    {
        return $query->where('type', PostType::Pengumuman->value);
    }

    public function scopeLatestPublished(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('id');
    }

    /**
     * Postingan yang sudah terbit (punya tanggal publikasi dan tidak dijadwalkan di masa depan).
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->whereNotNull('published_at')
            ->whereDate('published_at', '<=', now()->toDateString());
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->lte(today());
    }

    public function isScheduled(): bool
    {
        return $this->published_at !== null && $this->published_at->gt(today());
    }

    public function statusLabel(): string
    {
        if ($this->published_at === null) {
            return 'Draf';
        }

        return $this->isScheduled() ? 'Terjadwal' : 'Terbit';
    }

    /**
     * Isi postingan dipecah per paragraf (dipisahkan baris kosong).
     *
     * @return list<string>
     */
    public function bodyParagraphs(): array
    {
        $paragraphs = preg_split('/\R{2,}/', trim((string) $this->body)) ?: [];

        return array_values(array_filter(array_map('trim', $paragraphs), fn (string $paragraph): bool => $paragraph !== ''));
    }

    public function authorDisplayName(): string
    {
        return filled($this->author_name)
            ? $this->author_name
            : ($this->author?->name ?? 'Redaksi Kampus');
    }
}
