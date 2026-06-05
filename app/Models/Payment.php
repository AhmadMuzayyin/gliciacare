<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'visit_id',
    'cost_total',
    'payment_amount',
    'return_amount',
    'payment_method',
    'status',
])]
class Payment extends Model
{
    protected function casts(): array
    {
        return [
            'cost_total' => 'integer',
            'payment_amount' => 'integer',
            'return_amount' => 'integer',
        ];
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }
}
