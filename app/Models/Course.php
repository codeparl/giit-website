<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory, Notifiable;

 protected  $guarded = ['url'];
    protected $appends  = ['url'];
    protected  $casts = [];
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($course) {
            if (!empty($course->image)) {
                $imagePath = storage_path('app/public/assets/' . \Illuminate\Support\Str::after($course->image, 'assets/'));
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
            }
            updateMenu([
                'name' => $course->title,
                'pl' => ['Programs',  $course->menu_group],
                'delete'=>true,
            ],'sub');


        });

        static::creating(function ($course) {
            //update menu
        $action  = str_contains(strtolower($course->menu_group), 'career');
            updateMenu([
                'name' => $course->title,
                'pl' => ['Programs',  $course->menu_group],
                'id' => $course->id,
                'action'=> $action ? 'courses' : 'short_courses',
            ],'sub');
        });

        //clear the cache whenever these events are fired
        static::deleted(fn($c)=> Cache::forget('featured_courses'));
        static::created(fn($c)=> Cache::forget('featured_courses'));
        static::updated(fn($c)=> Cache::forget('featured_courses'));
    }

    public function getUrlAttribute(){

        $group  = str_contains(strtolower($this->menu_group), 'career');
        $page  =  $group ? 'career-courses' : 'short-courses' ;
        return url($page.'/'.Str::slug($this->title) . '?id=' . $this->id );

    }


    public function getImageAttribute($val){
        if($val) return $val;
        else return 'images/phd/image.jpg';
    }
public function scopeFeatured($query)
{
    return $query->where('is_featured', true)
    ->where('is_active', true)
    ->get();
}

public function department()
{
    return $this->belongsTo(Department::class, 'department_id');
}
}
