<?php

namespace App\Models;

use App\Enums\ActionStatus;
use App\Enums\InductionStage;
use Illuminate\Database\Eloquent\Model;

/**
 * @property array $data
 */
class LimitlessInquiry extends Model
{
    public function casts(): array
    {
        return [
            'action_status' => ActionStatus::class,
            'induction_stage' => InductionStage::class,
            'data' => 'array',
        ];
    }
}
