<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Staff extends Model
{
    use HasFactory, Notifiable;

 protected  $guarded = [];
    protected $appends  = [];
    protected  $casts = ['hire_date'=>'datetime'];
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($staff) {
            if (!empty($staff->image)) {
                $imagePath = storage_path('app/public/assets/' . \Illuminate\Support\Str::after($staff->image, 'assets/'));
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
            }
        });
    }


    public function getFullnameAttribute() {
        return $this->first_name .' '. $this->last_name;
    }
    public function getImageAttribute($val)
    {
        if ($val) return $val;
        else return 'images/phd/image.jpg';
    }
    public function department(){
        return $this->belongsTo(Department::class);
    }
}
