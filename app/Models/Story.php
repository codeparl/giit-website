<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    protected  $guarded = [];
    protected $appends  = [];
    protected  $casts = [];
    public function getImageAttribute($val)
    {

        if ($val) return $val;
        else return 'images/phd/image.jpg';
    }
}
