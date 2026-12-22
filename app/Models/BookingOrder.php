<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingOrder extends Model
{
    protected $table = 'booking_order';
    protected $primaryKey = 'orderId';
    public $timestamps = false;
    protected $guarded = [];
}
