<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Services\CourseService;
use App\custom\Traits\PostManagerActions;
use App\Models\Course as CoursePost;
use Illuminate\Support\Facades\File;

class Course extends ModelManager
{
    use PostManagerActions;


   public function runSubmit()
    {
        $request =  request();
        $courseService  =  new CourseService;
        if ($request->has('id')):
            $course  = CoursePost::find($request->id);
            $prev_name = $course->title;
            $courseService->update($request,$course);
             $modified =  $this->updateMenuItem($course,$prev_name);
            return response()->json([
                'message' => $course->title,
                '$modified'=>$modified
            ], 201);
        endif;

        $course = $courseService->create($request);
        $modified =  $this->updateMenuItem($course);
        return response()->json([
            'message' => 'Course stored successfully'
        ], 201);
    }

    public function updateMenuItem($course,$old='',$delete=false){
            $action  = str_contains(strtolower($course->menu_group), 'career');
            return   $this->updateMenu([
                'name' => $course->title,
                'pl' => ['Programs',  $course->menu_group],
                'delete'=>$delete,
                'id' => $course->id,
                'action'=> $action ? 'courses' : 'short_courses',
                'old_name' => $old, // Only needed when renaming
            ],'sub');

    }
    public function runCreate()
    {

        $view  =  view('dashboard.website.templates.create-course')->render();
        return response()->json(['view' => $view]);
    }


    public function runList()
    {
        $view  =  view(
            'dashboard.website.templates.all-courses',
            ['courses' => CoursePost::paginate(10)]
        )->render();
        return response()->json(['view' => $view]);
    }


    public function runDelete()
    {

        $course = CoursePost::find(request()->id);
     ( new CourseService)->delete($course);
    $modified =  $this->updateMenuItem($course,delete:true);

        return response()->json(['message' => 'deleted','menu deleted'=>$modified]);
    }

    public function runEdit()
    {
        $CoursePost  =  CoursePost::find(request()->id);
        $view  =  view('dashboard.website.templates.create-course', ['course' => $CoursePost])
            ->render();
        return response()->json(['view' => $view]);
    }

}
