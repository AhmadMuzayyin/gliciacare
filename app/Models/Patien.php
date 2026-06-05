<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'rm',
    'fullname',
    'date_of_birth',
    'gender',
    'telephone',
    'age',
    'visits_count',
])]
class Patien extends Model
{
    public function address(): HasOne
    {
        return $this->hasOne(PatienAddres::class);
    }

    public function queues(): HasMany
    {
        return $this->hasMany(Queue::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }
}
