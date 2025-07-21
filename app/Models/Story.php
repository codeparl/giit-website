<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
class Story extends Model
{
    use HasFactory, Notifiable;
    protected  $guarded = [];
    protected $appends  = [];
    protected  $casts = [];

    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($story) {
            if (!empty($story->image)) {
                $imagePath = storage_path('app/public/assets/' . Str::after($story->image,'assets/'));
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
            }
        });
    }
    public function getImageAttribute($val)
    {
        if ($val) return $val;
        else return 'images/phd/image.jpg';
    }
}
