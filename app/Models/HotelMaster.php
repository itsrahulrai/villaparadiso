<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelMaster extends Model
{
    protected $table = 'hotels_master';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $guarded = [];
}
