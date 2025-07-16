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

             $modified =  $this->updateMenu([
                'name' => $course->title,
                  'pl' => ['Programs', 'Career  Programs'],
                'route_base' => 'career-courses',
                'action' => 'page',
                'id' => $course->id,
                'old_name' =>$prev_name  // Only needed when renaming
            ],'sub');
            return response()->json([
                'message' => $course->title,
                '$modified'=>$modified
            ], 201);
        endif;

        $course = $courseService->create($request);
         $modified =  $this->updateMenu([
                'name' => $course->title,
                'route_base' => 'career-courses',
                'action' => 'page',
                'id' => $course->id,
                'old_name' => '', // Only needed when renaming
            ],'sub');
        return response()->json([
            'message' => 'Course stored successfully'
        ], 201);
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

       $this->updateMenu([
                'name' => $course->title,
                'route_base' => 'career-courses',
                'pl' => ['Programs', 'Career  Programs'],
                'action' => 'page',
                'delete'=>true,
                'id' => $course->id,
                'old_name' => $course->title,

            ],'sub');
        return response()->json(['message' => 'deleted']);
    }

    public function runEdit()
    {
        $CoursePost  =  CoursePost::find(request()->id);
        $view  =  view('dashboard.website.templates.create-course', ['course' => $CoursePost])
            ->render();
        return response()->json(['view' => $view]);
    }

}
