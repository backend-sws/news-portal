<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaStorageService
{
    public static function disk(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        $disk = static::disk();

        return $file->store($directory, ['disk' => $disk, 'visibility' => 'public']);
    }

    public static function delete(?string $path): void
    {
        if (empty($path) || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        $disk = static::disk();

        if (Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        } elseif ($disk !== 'public' && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public static function url(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
        $disk = static::disk();

        if ($disk === 'public') {
            return asset('storage/'.$cleanPath);
        }

        return Storage::disk($disk)->url($cleanPath);
    }
}
