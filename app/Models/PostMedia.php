<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['post_id', 'file_path', 'media_type', 'sort_order'])]
class PostMedia extends Model
{
    //
}
