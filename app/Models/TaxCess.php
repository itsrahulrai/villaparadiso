<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxCess extends Model
{
    protected $table = 'tax_cess';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];
}
