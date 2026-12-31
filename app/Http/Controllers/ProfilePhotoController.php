<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\UploadDisk;
use GdImage;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ProfilePhotoController extends Controller
{
    /**
     * Sisi thumbnail yang disajikan ke browser (px).
     * 2x dari pemakaian terbesar (avatar profil 80px) agar tetap tajam di layar retina.
     */
    private const PREVIEW_SIZE = 320;

    public function show(User $user): Response
    {
        $disk = UploadDisk::disk();
        $path = $user->avatar_path;

        abort_unless($path && $disk->exists($path), 404);

        $headers = [
            'Content-Type' => $this->mimeType($path),
            'Cache-Control' => 'public, max-age=86400',
        ];

        $preview = $this->previewFor($disk, $path);

        if ($preview !== null) {
            return response()->file($preview, $headers);
        }

        $contents = $disk->get($path);
        abort_if($contents === null, 404);

        // Content-Type diset eksplisit agar tidak bergantung pada ekstensi php_fileinfo.
        return response($contents, 200, $headers);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'avatar.required' => 'Pilih foto terlebih dahulu.',
            'avatar.image' => 'File yang dipilih harus berupa gambar.',
            'avatar.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'avatar.max' => 'Ukuran foto maksimal 2 MB.',
            'avatar.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya tidak melebihi 2 MB.',
        ]);

        $user = $request->user();
        $previousPath = $user->avatar_path;

        $path = $request->file('avatar')->store('avatars', UploadDisk::name());

        $user->update(['avatar_path' => $path]);

        if ($previousPath) {
            $this->forgetPreview($previousPath);
            UploadDisk::disk()->delete($previousPath);
        }

        return back()->with('status', 'Foto profil berhasil diperbarui.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->avatar_path) {
            $this->forgetPreview($user->avatar_path);
            UploadDisk::disk()->delete($user->avatar_path);
            $user->update(['avatar_path' => null]);
        }

        return back()->with('status', 'Foto profil berhasil dihapus.');
    }

    /**
     * Buat (sekali) dan kembalikan path thumbnail persegi yang tajam untuk avatar.
     * Membaca isi file lewat disk agar bekerja untuk disk lokal maupun R2/S3.
     * Mengembalikan null bila gambar tidak bisa diproses, sehingga file asli dipakai.
     */
    private function previewFor(Filesystem $disk, string $path): ?string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $extension = $extension === 'jpeg' ? 'jpg' : $extension;

        if (! in_array($extension, ['jpg', 'png', 'webp'], true) || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        $directory = $this->previewDirectory();
        $preview = $directory.'/'.md5($path).'.'.$extension;

        try {
            $lastModified = (int) $disk->lastModified($path);
        } catch (Throwable) {
            $lastModified = 0;
        }

        if (is_file($preview) && $lastModified > 0 && filemtime($preview) >= $lastModified) {
            return $preview;
        }

        $contents = $disk->get($path);

        if (! is_string($contents) || $contents === '') {
            return null;
        }

        $source = @imagecreatefromstring($contents);

        if (! $source instanceof GdImage) {
            return null;
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $side = min($width, $height);
        $size = min(self::PREVIEW_SIZE, $side);

        $target = imagecreatetruecolor($size, $size);
        imagealphablending($target, false);
        imagesavealpha($target, true);
        imagefilledrectangle($target, 0, 0, $size - 1, $size - 1, imagecolorallocatealpha($target, 0, 0, 0, 127));

        imagecopyresampled(
            $target,
            $source,
            0,
            0,
            intdiv($width - $side, 2),
            intdiv($height - $side, 2),
            $size,
            $size,
            $side,
            $side,
        );

        imagedestroy($source);

        if (! is_dir($directory) && ! @mkdir($directory, 0775, true) && ! is_dir($directory)) {
            imagedestroy($target);

            return null;
        }

        $written = match ($extension) {
            'png' => imagepng($target, $preview, 7),
            'webp' => imagewebp($target, $preview, 88),
            default => imagejpeg($target, $preview, 90),
        };

        imagedestroy($target);

        return $written ? $preview : null;
    }

    private function mimeType(string $file): string
    {
        return match (strtolower(pathinfo($file, PATHINFO_EXTENSION))) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            default => 'image/jpeg',
        };
    }

    private function forgetPreview(string $path): void
    {
        foreach (['jpg', 'png', 'webp'] as $extension) {
            $preview = $this->previewDirectory().'/'.md5($path).'.'.$extension;

            if (is_file($preview)) {
                @unlink($preview);
            }
        }
    }

    private function previewDirectory(): string
    {
        return storage_path('app/avatar-previews');
    }
}
