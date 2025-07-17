<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Story extends Model
{
    use HasFactory, Notifiable;
    protected  $guarded = [];
    protected $appends  = [];
    protected  $casts = [];
    public function getImageAttribute($val)
    {
        if ($val) return $val;
        else return 'images/phd/image.jpg';
    }
}
