<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminUser extends Model
{
    protected $table = 'usertbl';
    protected $primaryKey = 'userId';
    public $timestamps = false;
    protected $guarded = [];
}
