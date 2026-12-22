<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoAd extends Model
{
    protected $table = 'promo_ads';
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
