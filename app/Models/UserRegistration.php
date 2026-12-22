<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRegistration extends Model
{
    protected $table = 'userregistration';
    protected $primaryKey = 'uid';
    public $timestamps = false;
    protected $guarded = [];
}
