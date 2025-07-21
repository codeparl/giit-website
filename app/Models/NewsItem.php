<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class NewsItem extends Model {
    use HasFactory, Notifiable;
    protected  $guarded = [];
     protected $appends  = [];
      protected  $casts = ['date'=>'datetime'];

    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($newsItem) {
            if (!empty($newsItem->image)) {
                $imagePath = storage_path('app/public/assets/' . \Illuminate\Support\Str::after($newsItem->image, 'assets/'));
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
