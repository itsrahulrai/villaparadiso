<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeHotDeal extends Model
{
    protected $table = 'home_hotdeals';
    protected $primaryKey = 'hotelId';
    public $timestamps = false;
    protected $guarded = [];
}
