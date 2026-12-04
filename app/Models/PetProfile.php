<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'name', 'species', 'breed', 'gender', 'date_of_birth', 'is_selected'])]
class PetProfile extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sentPals(): HasMany
    {
        return $this->hasMany(Pal::class, 'pet_profile_id');
    }

    public function receivedPals(): HasMany
    {
        return $this->hasMany(Pal::class, 'pal_pet_profile_id');
    }
}
