<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'registration_code',
    'patien_id',
    'scheduled_at',
    'queue_number',
    'status',
])]
class Queue extends Model
{
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'queue_number' => 'integer',
        ];
    }

    public function patien(): BelongsTo
    {
        return $this->belongsTo(Patien::class);
    }

    public function visit(): HasOne
    {
        return $this->hasOne(Visit::class);
    }
}
