<?php

namespace App\Models;

use App\Enums\ConsultationStatus;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property ?CarbonInterface $at
 */
class Consultation extends Model
{
    use HasFactory;
    use SoftDeletes;

    public function casts(): array
    {
        return [
            'at' => 'datetime',
            'status' => ConsultationStatus::class,
        ];
    }

    public function leadCapture(): BelongsTo
    {
        return $this->belongsTo(LeadCapture::class);
    }
}
