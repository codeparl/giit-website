<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Alumnus extends Model
{
    use HasFactory, Notifiable;
    protected  $guarded = [];
    protected  $casts = ['year'=>'datetime'];

    public function getImageAttribute($val){
        if($val) return $val;
        else return 'images/phd/image.jpg';
    }
}
