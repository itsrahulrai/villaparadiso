<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $table = 'blog_post';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];
}
