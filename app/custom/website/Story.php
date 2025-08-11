<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\services\StoryService;
use App\custom\Traits\PostManagerActions;
use App\Models\Story as StoryPost;
use Illuminate\Support\Facades\File;

class Story extends ModelManager
{
    use PostManagerActions;


   public function runSubmit()
    {
        $request =  request();
        $storyService  =  new StoryService;
        if ($request->has('id')):
           $data =  $storyService->update(StoryPost::find($request->id),request()->all());
            return response()->json([
                'message' => 'Story  updated successfully',
                $data
            ], 201);
        endif;

        $storyService->store(request()->all());
        return response()->json([
            'message' => 'Story stored successfully'
        ], 201);
    }

    public function runCreate()
    {

        $view  =  view('dashboard.website.templates.create-story')->render();
        return response()->json(['view' => $view]);
    }


    public function runList()
    {
        $view  =  view(
            'dashboard.website.templates.all-stories',
            ['stories' => StoryPost::paginate(10)]
        )->render();
        return response()->json(['view' => $view]);
    }


    public function runDelete()
    {

      ( new StoryService)->delete(StoryPost::find(request()->id));

        return response()->json(['message' => 'Story deleted']);
    }

    public function runEdit()
    {
        $StoryPost  =  StoryPost::find(request()->id);
        $view  =  view('dashboard.website.templates.create-story', ['story' => $StoryPost])
            ->render();
        return response()->json(['view' => $view]);
    }

}
