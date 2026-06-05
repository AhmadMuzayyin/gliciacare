<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class Provinsi extends Model
{
    public function kabupatens(): HasMany
    {
        return $this->hasMany(Kabupaten::class);
    }
}
