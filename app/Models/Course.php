<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected  $guarded = [];
    protected  $casts = ['is_active'=>'integer'];

public function getImageAttribute($val){

    if($val) return $val;
    else return 'images/phd/image.jpg';


}
}
