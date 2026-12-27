<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\ImageStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * Menyimpan / mengganti / menghapus gambar unggahan admin lewat Storage
 * dengan disk default dari konfigurasi (config('filesystems.default')).
 */
trait HandlesImageUploads
{
    protected function syncUploadedImage(
        Model $model,
        Request $request,
        string $directory,
        string $column = 'image'
    ): void {
        $file = $request->file($column);
        $old = $model->getAttribute($column);

        if ($file instanceof UploadedFile) {
            $path = ImageStore::store($file, $directory);
            $model->setAttribute($column, $path);

            if (is_string($old) && $old !== '' && $old !== $path) {
                ImageStore::delete($old);
            }

            return;
        }

        if ($request->boolean('remove_image') && is_string($old) && $old !== '') {
            ImageStore::delete($old);
            $model->setAttribute($column, null);
        }
    }
}
