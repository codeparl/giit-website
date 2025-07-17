<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Traits\PostManagerActions;
use App\Models\Alumnus as AlumnusPost;
use Illuminate\Support\Facades\File;

class Alumnus extends ModelManager
{
    use PostManagerActions;


   public function runSubmit()
    {
        //store the submitted AlumnusPost data
        // Validate incoming request
        $request =  request();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'required|date',
            'bio' => 'required|string',
            'story' => 'string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // image validation
        ]);

        if ($request->has('id'))
            $AlumnusPost  =  AlumnusPost::find($request->id);
        else
            $AlumnusPost = new AlumnusPost();
        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = storeImage($request, 'image', true, 'assets/images/alumni');
            if ($request->has('id') && $AlumnusPost->image) {
                $filePath = storage_path('app/public/' . $AlumnusPost->image);
                if (file_exists($filePath)) {
                    File::delete($filePath);
                }
            }
        }

        // Store the AlumnusPost

        $AlumnusPost->name = $validated['name'];
        $AlumnusPost->year = $validated['year'];
        $AlumnusPost->bio = $validated['bio'];
        $AlumnusPost->story = $validated['story'] ?? null;


        if ($request->has('id')):

            $AlumnusPost->image = $imagePath ?? $AlumnusPost->image;
            $AlumnusPost->update();
            return response()->json([
                'message' => 'Alumnus  updated successfully',
                'newsItem' => $AlumnusPost
            ], 201);
        endif;
        $AlumnusPost->image = $imagePath ?? null;
        $AlumnusPost->save();

        return response()->json([
            'message' => 'Alumnus stored successfully',
            'AlumnusPost' => $AlumnusPost
        ], 201);
    }

    public function runCreate()
    {

        $view  =  view('dashboard.website.templates.add-alumni')->render();
        return response()->json(['view' => $view]);
    }


    public function runList()
    {
        $view  =  view(
            'dashboard.website.templates.all-alumnus',
            ['alumni' => AlumnusPost::get()]
        )->render();
        return response()->json(['view' => $view]);
    }


    public function runDelete()
    {

        $event  =  AlumnusPost::find(request()->id);
        if ($event) $event->delete();

        return response()->json(['message' => 'event deleted']);
    }

    public function runEdit()
    {
        $AlumnusPost  =  AlumnusPost::find(request()->id);
        $view  =  view('dashboard.website.templates.add-alumni', ['alumnus' => $AlumnusPost])
            ->render();
        return response()->json(['view' => $view]);
    }

}
