<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class PostCategory extends Pivot
{
    public $incrementing = true;

    public $primaryKey = 'id';
}
