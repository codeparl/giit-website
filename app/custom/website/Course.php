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
            $courseService->update($request,CoursePost::find($request->id));
            return response()->json([
                'message' => 'Course  updated successfully'
            ], 201);
        endif;

        $courseService->create($request);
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

      ( new CourseService)->delete(CoursePost::find(request()->id));

        return response()->json(['message' => 'Course deleted']);
    }

    public function runEdit()
    {
        $CoursePost  =  CoursePost::find(request()->id);
        $view  =  view('dashboard.website.templates.create-course', ['course' => $CoursePost])
            ->render();
        return response()->json(['view' => $view]);
    }

}
