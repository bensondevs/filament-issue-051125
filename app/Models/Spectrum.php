<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $name
 */
class Spectrum extends Model
{
    protected $table = 'spectra';

    public function getTableColumnKey(): string
    {
        return str(preg_replace('/[^A-Za-z0-9 ]/', '', $this->name))
            ->lower()
            ->snake()
            ->toString();
    }
}
