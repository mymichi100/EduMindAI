<?php

namespace App\Http\Controllers;

use App\Models\User;
use GdImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProfilePhotoController extends Controller
{
    /**
     * Sisi thumbnail yang disajikan ke browser (px).
     * 2x dari pemakaian terbesar (avatar profil 80px) agar tetap tajam di layar retina.
     */
    private const PREVIEW_SIZE = 320;

    public function show(User $user): BinaryFileResponse
    {
        $disk = Storage::disk('public');
        $path = $user->avatar_path;

        abort_unless($path && $disk->exists($path), 404);

        $absolute = $disk->path($path);
        $file = $this->previewFor($path, $absolute) ?? $absolute;

        // Content-Type diset eksplisit agar tidak bergantung pada ekstensi php_fileinfo.
        return response()->file($file, [
            'Content-Type' => $this->mimeType($file),
            'Cache-Control' => 'public, max-age=86400',
        ]);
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

        $path = $request->file('avatar')->store('avatars', 'public');

        $user->update(['avatar_path' => $path]);

        if ($previousPath) {
            $this->forgetPreview($previousPath);
            Storage::disk('public')->delete($previousPath);
        }

        return back()->with('status', 'Foto profil berhasil diperbarui.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->avatar_path) {
            $this->forgetPreview($user->avatar_path);
            Storage::disk('public')->delete($user->avatar_path);
            $user->update(['avatar_path' => null]);
        }

        return back()->with('status', 'Foto profil berhasil dihapus.');
    }

    /**
     * Buat (sekali) dan kembalikan path thumbnail persegi yang tajam untuk avatar.
     * Mengembalikan null bila gambar tidak bisa diproses, sehingga file asli dipakai.
     */
    private function previewFor(string $path, string $absolute): ?string
    {
        $extension = strtolower(pathinfo($absolute, PATHINFO_EXTENSION));
        $extension = $extension === 'jpeg' ? 'jpg' : $extension;

        if (! in_array($extension, ['jpg', 'png', 'webp'], true) || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        $directory = $this->previewDirectory();
        $preview = $directory.'/'.md5($path).'.'.$extension;

        if (is_file($preview) && filemtime($preview) >= filemtime($absolute)) {
            return $preview;
        }

        $contents = @file_get_contents($absolute);
        $source = $contents === false ? false : @imagecreatefromstring($contents);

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
