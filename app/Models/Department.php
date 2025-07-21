<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Department extends Model
{
	use HasFactory, Notifiable;
 protected  $guarded = [];
    protected $appends  = [];
    protected  $casts = [];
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

            $config =   ['name' => $eventItem->name,
            'delete' => true,
            'id' => $eventItem->id,
            'action' => 'Departments',
        ];
            updateMenu($config,'top');
        });


        //update menu when adding department
        static::creating(function($department){
             updateMenu([
            'name' => $department->name,
            'id' => $department->id,
            'action' => 'Departments',
        ]);

        });
    }

    public function courses(){
        return $this->hasMany(Course::class, 'department_id');
    }

    public function staff()
    {
        return $this->hasMany(Staff::class, 'department_id');
    }
}
