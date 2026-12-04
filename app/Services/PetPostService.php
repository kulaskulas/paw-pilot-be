<?php

namespace App\Services;
use App\Models\PetPost;
use App\Models\PostMedia;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\DB;

class PetPostService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private FileUploadService $fileUploadService)
    {
        //
    }

    public function createPetPost(array $data)
    {
        $user = auth()->user();
        $petProfile = $user->profile()->firstOrFail();

        $data['pet_profile_id'] = $petProfile->id;

        return DB::transaction(function () use ($data) {
            $post = PetPost::create($data);

            $this->fileUploadService->uploadFile([
                'post_id' => $post->id,
                'media' => $data['media'] ?? []
            ]);

            return $post;
        });


    }
}
