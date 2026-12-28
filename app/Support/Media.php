<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Pengelolaan berkas gambar melalui disk yang ditentukan di konfigurasi.
 */
class Media
{
    public static function disk(): string
    {
        return (string) config('filesystems.upload_disk', 'public');
    }

    public static function upload(UploadedFile $file, string $folder): string
    {
        return $file->store($folder, self::disk());
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        // Aset statis bawaan (/images/...) atau tautan eksternal dipakai apa adanya.
        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return Storage::disk(self::disk())->url($path);
    }

    public static function delete(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, ['http://', 'https://', '/'])) {
            return;
        }

        $disk = Storage::disk(self::disk());

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
