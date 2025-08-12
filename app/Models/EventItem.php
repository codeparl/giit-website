<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class EventItem extends Model
{
    use HasFactory, Notifiable;

 protected  $guarded = [];
    protected $appends  = [];
    protected  $casts = ['start'=>'datetime', 'end'=>'datetime'];
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($eventItem) {
            if (!empty($eventItem->image)) {
                $imagePath = storage_path('app/public/assets/' . \Illuminate\Support\Str::after($eventItem->image, 'assets/'));
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
            }
        });
    }


    public function getImageAttribute($image){
        if($image == null)
            return 'images/bg/books.jpg';
        else return $image;
    }
}
