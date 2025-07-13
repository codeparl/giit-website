<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected  $guarded = [];
    protected  $casts = ['show_on_menu'=>'boolean', 'sections'=>'json'];

    use HasFactory;


    public function getSectionsAttribute($data){
        if(is_array($data))
        return $data;
        return json_decode(json_decode($data, true), true);
    }
}
