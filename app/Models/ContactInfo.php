<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInfo extends Model
{
    protected $table = 'contact_info';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $guarded = [];
}
