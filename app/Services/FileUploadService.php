<?php

namespace App\Services;

use App\Models\PostMedia;
use Illuminate\Support\Facades\Storage;

class FileUploadService
{
    public function uploadFile(array $request): void
    {
        $medias = $request['media'] ?? [];
        $postId = $request['post_id'] ?? null;

        foreach (array_values($medias) as $index => $file) {
            $mediaType = $this->getMediaType($file);

            if ($mediaType === 'unknown') {
                continue;
            }

            $path = Storage::disk('public')->put(
                'pet-posts',
                $file
            );

            PostMedia::create([
                'post_id' => $postId,
                'file_path' => $path,
                'media_type' => $mediaType,
                'sort_order' => $index,
            ]);
        }
    }

    public function getMediaType($file): string
    {
        $mimeType = (string) $file->getMimeType();

        if (str_starts_with($mimeType, 'image/')) {
            return 'image';
        }

        if (str_starts_with($mimeType, 'video/')) {
            return 'video';
        }

        return 'unknown';
    }
}
