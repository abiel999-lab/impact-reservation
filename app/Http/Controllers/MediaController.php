<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function public(string $path)
    {
        $base = realpath(storage_path('app/public'));
        $full = realpath($base . DIRECTORY_SEPARATOR . $path);

        // Lindungi dari path traversal & cek file
        if (! $full || strpos($full, $base) !== 0 || ! is_file($full)) {
            abort(404);
        }

        $mime = mime_content_type($full) ?: 'application/octet-stream';

        return response()->file($full, [
            'Content-Type'  => $mime,
            'Cache-Control' => 'public, max-age=604800, immutable',
        ]);
    }
}
