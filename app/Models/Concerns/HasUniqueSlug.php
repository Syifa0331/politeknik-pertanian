<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Membuat slug unik secara otomatis dari kolom sumber (default: "name").
 * Jika slug sudah terpakai, ditambahkan akhiran -2, -3, dan seterusnya.
 */
trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::creating(function (Model $model): void {
            if (blank($model->slug)) {
                $model->slug = $model->generateUniqueSlug(
                    (string) $model->getAttribute($model->slugSourceColumn())
                );
            }
        });

        static::updating(function (Model $model): void {
            $source = $model->slugSourceColumn();

            if (blank($model->slug) || ($model->isDirty($source) && ! $model->isDirty('slug'))) {
                $model->slug = $model->generateUniqueSlug(
                    (string) $model->getAttribute($source)
                );
            }
        });
    }

    protected function slugSourceColumn(): string
    {
        return 'name';
    }

    public function generateUniqueSlug(string $source): string
    {
        $base = Str::slug($source);

        if ($base === '') {
            $base = 'item';
        }

        $slug = $base;
        $suffix = 2;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($this->exists, fn ($query) => $query->whereKeyNot($this->getKey()))
                ->exists()
        ) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
