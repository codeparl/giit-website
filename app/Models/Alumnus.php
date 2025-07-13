<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumnus extends Model
{
    protected  $guarded = [];
    protected  $casts = ['year'=>'datetime'];

public function getImageAttribute($val){

    if($val) return $val;
    else return 'images/phd/image.jpg';


}
}
