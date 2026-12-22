<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillaGallery extends Model
{
    protected $table = 'villa_gallery';
    protected $primaryKey = 'ID';
    public $timestamps = false;
    protected $guarded = [];
}
