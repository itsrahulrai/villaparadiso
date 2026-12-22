<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSlider extends Model
{
    protected $table = 'home_slider';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $guarded = [];
}
