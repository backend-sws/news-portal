<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaController extends Controller
{
    public function __invoke(string $path): BinaryFileResponse
    {
        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if ($normalized === '' || str_contains($normalized, '..') || str_contains($normalized, "\0")) {
            abort(404);
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($normalized)) {
            abort(404);
        }

        $rootPath = realpath($disk->path(''));
        $filePath = realpath($disk->path($normalized));

        if (
            $rootPath === false
            || $filePath === false
            || ! str_starts_with($filePath, rtrim($rootPath, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)
        ) {
            abort(404);
        }

        return response()->file($filePath, [
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
}
