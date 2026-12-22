<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class RoomCategory extends Model
{
    protected $table = 'room_category';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $guarded = [];

    public function prices()
    {
        return $this->hasMany(HotelPrice::class, 'roomId', 'Id');
    }

    public function getSlugAttribute(): string
    {
        return Str::slug($this->room_name ?: 'room-' . $this->Id);
    }

    public function currentPrice(): ?HotelPrice
    {
        return $this->prices()->orderByDesc('Id')->first();
    }
}
