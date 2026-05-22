<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;

class StorageController extends Controller
{
    /**
     * Serve a file from the database-backed storage.
     *
     * @param string $path
     * @return Response
     */
    public function serve(string $path)
    {
        $disk = Storage::disk('public');

        if (!$disk->exists($path)) {
            abort(404);
        }

        try {
            $contents = $disk->get($path);
            $mimeType = $disk->mimeType($path);
            $size = $disk->size($path);

            return response($contents)
                ->header('Content-Type', $mimeType)
                ->header('Content-Length', $size)
                ->header('Cache-Control', 'public, max-age=31536000, immutable');
        } catch (\Exception $e) {
            abort(404);
        }
    }
}
