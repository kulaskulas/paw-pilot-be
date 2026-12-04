<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use App\Models\PostMedia;

class FileUploadService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function uploadFile($request)
    {
        $medias = $request['media'] ?? [];
        $postId = $request['post_id'] ?? null;

        foreach ($medias as $file) {
            $mediaType = $this->getMediaType($file);

            $path = Storage::disk('public')->put(
                'pet-posts',
                $file
            );

            $media = PostMedia::create([
                'post_id' => $postId,
                'file_path' => $path,
                'media_type' => $mediaType,
                'sort_order' => 0,
            ]);
        }
        // $url = Storage::disk('public')->url($path);
    }

    public function getMediaType($file)
    {
        $mimeType = $file->getMimeType();

        if (str_starts_with($mimeType, 'image/')) {
            return 'image';
        } elseif (str_starts_with($mimeType, 'video/')) {
            return 'video';
        }

        return 'unknown';
    }
}
