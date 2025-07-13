<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventItem extends Model
{
    protected  $guarded = [];
    protected  $casts = ['start'=>'datetime', 'end'=>'datetime'];


    public function getImageAttribute($image){
        if($image == null)
        return 'images/bg/books.jpg';
    else return $image;
    }
}
