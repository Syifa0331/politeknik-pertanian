<?php

namespace App\Models\Concerns;

use App\Support\ImageStore;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * Accessor image_url (memakai Storage::url untuk berkas unggahan) dan
 * pembersihan berkas unggahan saat model dihapus.
 */
trait HasImageUrl
{
    public static function bootHasImageUrl(): void
    {
        static::deleted(function (Model $model): void {
            ImageStore::delete($model->getAttribute('image'));
        });
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => ImageStore::url(
            $this->getAttribute('image')
        ));
    }
}
