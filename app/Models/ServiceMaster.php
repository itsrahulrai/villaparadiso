<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceMaster extends Model
{
    protected $table = 'service_master';
    protected $primaryKey = 'ID';
    public $timestamps = false;
    protected $guarded = [];
}
