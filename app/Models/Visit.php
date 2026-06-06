<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'queue_id',
    'patien_id',
    's',
    'o',
    'a',
    'p',
    'visited_at',
    'status',
    'actions',
])]

class Visit extends Model
{
    public function queue(): BelongsTo
    {
        return $this->belongsTo(Queue::class);
    }

    public function patien(): BelongsTo
    {
        return $this->belongsTo(Patien::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
