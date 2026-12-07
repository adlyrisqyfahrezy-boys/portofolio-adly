<?php

namespace App\Support;

use Illuminate\Support\Str;

class MediaUrl
{
    /**
     * Resolve a stored media path (seeded public asset, storage upload, or external URL) to a browser-ready URL.
     */
    public static function resolve(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        $normalized = ltrim($path, '/');

        if (Str::startsWith($normalized, ['images/', 'documents/', 'storage/'])) {
            return asset($normalized);
        }

        return asset('storage/'.$normalized);
    }
}
