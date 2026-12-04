<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['pet_profile_id', 'content', 'visibility', 'tag'])]
class PetPost extends Model
{
    //
}
