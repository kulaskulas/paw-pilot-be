<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['pet_profile_id', 'pal_pet_profile_id', 'status'])]
class Pal extends Model
{
    use SoftDeletes;

    public function petProfile(): BelongsTo
    {
        return $this->belongsTo(PetProfile::class, 'pet_profile_id');
    }

    public function palPetProfile(): BelongsTo
    {
        return $this->belongsTo(PetProfile::class, 'pal_pet_profile_id');
    }
}
