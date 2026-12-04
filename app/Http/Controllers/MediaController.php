<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    /**
     * Stream a validated file from the public storage disk safely.
     */
    public function show(string $path): StreamedResponse
    {
        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if (
            $normalized === ''
            || str_contains($normalized, '..')
            || str_contains($normalized, "\0")
            || ! Storage::disk('public')->exists($normalized)
        ) {
            abort(404);
        }

        return Storage::disk('public')->response($normalized);
    }
}
