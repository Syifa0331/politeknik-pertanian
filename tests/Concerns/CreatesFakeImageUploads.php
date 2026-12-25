<?php

namespace Tests\Concerns;

use Illuminate\Http\UploadedFile;

trait CreatesFakeImageUploads
{
    /**
     * PNG 1x1 valid (tanpa membutuhkan ekstensi GD).
     */
    private function pngBytes(): string
    {
        return (string) base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='
        );
    }

    /**
     * Berkas unggahan gambar asli untuk pengujian validasi mimes/max/Storage.
     */
    protected function fakeImageUpload(string $name = 'gambar.png', bool $oversized = false): UploadedFile
    {
        $bytes = $this->pngBytes();

        if ($oversized) {
            // Total > 2 MB (2048 KB) tetapi header PNG tetap valid.
            $bytes .= str_repeat("\0", 2 * 1024 * 1024 + 64 * 1024);
        }

        $path = tempnam(sys_get_temp_dir(), 'upl_');
        file_put_contents($path, $bytes);

        return new UploadedFile($path, $name, 'image/png', null, true);
    }
}
