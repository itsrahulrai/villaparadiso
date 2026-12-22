<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelPrice extends Model
{
    protected $table = 'hotel_price';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $guarded = [];

    public function room()
    {
        return $this->belongsTo(RoomCategory::class, 'roomId', 'Id');
    }
}
