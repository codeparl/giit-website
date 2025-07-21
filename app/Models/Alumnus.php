<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Alumnus extends Model
{
    use HasFactory, Notifiable;
    protected  $guarded = [];
    protected $appends  = [];
    protected  $casts = ['year'=>'datetime'];

    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($alumnus) {
            if (!empty($alumnus->image)) {
                $imagePath = storage_path('app/public/assets/' . \Illuminate\Support\Str::after($alumnus->image, 'assets/'));
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
            }
        });
    }

public function getImageAttribute($val){
        if($val) return $val;
        else return 'images/phd/image.jpg';
}


}
