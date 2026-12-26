<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;

/**
 * Disk penyimpanan upload (avatar, gambar materi, dokumen).
 *
 * Lokal memakai disk "public" (storage/app/public). Produksi dapat memakai
 * disk "s3" yang diarahkan ke Cloudflare R2 lewat UPLOADS_DISK=s3.
 */
final class UploadDisk
{
    public static function name(): string
    {
        $disk = trim((string) config('filesystems.uploads_disk', 'public'));

        return $disk !== '' ? $disk : 'public';
    }

    public static function disk(): Filesystem
    {
        return Storage::disk(self::name());
    }
}
