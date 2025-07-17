<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Staff extends Model
{
    use HasFactory, Notifiable;
    protected  $guarded = [];
    protected $appends  = ['fullname'];
    protected  $casts = ['hire_date'=>'datetime'];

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
