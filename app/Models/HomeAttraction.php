<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeAttraction extends Model
{
    protected $table = 'home_attraction';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $guarded = [];
}
