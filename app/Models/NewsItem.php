<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsItem extends Model
{
protected  $guarded = [];
    protected  $casts = ['date'=>'datetime'];

public function getImageAttribute($val){

    if($val) return $val;
    else return 'images/phd/image.jpg';


}

}
