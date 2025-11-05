<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class PostAuthor extends Pivot
{
    public $incrementing = true;

    public $primaryKey = 'id';
}
