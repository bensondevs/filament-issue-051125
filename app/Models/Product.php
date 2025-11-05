<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Whitecube\LaravelPrices\HasPrices;

/**
 * @property string $name
 * @property ?string $description
 */
class Product extends Model
{
    use HasPrices;
    use SoftDeletes;

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}
