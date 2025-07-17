<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class EventItem extends Model
{
    use HasFactory, Notifiable;
    protected  $guarded = [];
    protected  $casts = ['start'=>'datetime', 'end'=>'datetime'];

    public function getImageAttribute($image){
        if($image == null)
            return 'images/bg/books.jpg';
        else return $image;
    }
}
