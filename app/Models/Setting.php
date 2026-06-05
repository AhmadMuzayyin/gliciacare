<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'icon',
    'business',
    'owner',
    'sip_number',
    'address',
    'telephone',
])]
class Setting extends Model {}
