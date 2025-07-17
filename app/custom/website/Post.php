<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Traits\PostManagerActions;
use App\Models\Post as PostItem;
use Illuminate\Support\Facades\File;

class Post extends ModelManager
{
    use PostManagerActions;


    public function runSubmit()
    {
        //store the submitted PostItem data
        // Validate incoming request
        $request =  request();
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'slug' => 'required|string',
            'excerpt' => 'required|string',
            'status' => 'required|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // image validation
        ]);

        if ($request->has('id'))
            $PostItem  =  PostItem::find($request->id);
        else
            $PostItem = new PostItem();
        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = storeImage($request, 'image', true, 'assets/images/PostItems');
            if ($request->has('id') && $PostItem->image) {
                $filePath = storage_path('app/public/' . $PostItem->image);
                if (file_exists($filePath)) {
                    File::delete($filePath);
                }
            }
        }

        // Store the PostItem

        $PostItem->title = $validated['title'];
        $PostItem->slug = $validated['slug'];
        $PostItem->status = $validated['status'];
        $PostItem->content = $validated['content'] ?? '';
        $PostItem->excerpt = $validated['excerpt'];
         $PostItem->author_id = auth()->user()->id;


        if ($request->has('id')):

            $PostItem->image = $imagePath ?? $PostItem->image;
            $PostItem->update();
            return response()->json([
                'message' => 'Post  updated successfully',
                'newsItem' => $PostItem
            ], 201);
        endif;
        $PostItem->image = $imagePath ?? null;
        $PostItem->save();

        return response()->json([
            'message' => 'Post stored successfully',
            'PostItem' => $PostItem
        ], 201);
    }


    public function runCreate()
    {

        $view  =  view('dashboard.website.templates.create-post')->render();
        return response()->json(['view' => $view]);
    }

    public function runList()
    {
        $view  =  view(
            'dashboard.website.templates.all-posts',
            ['posts' => PostItem::get()]
        )->render();
        return response()->json(['view' => $view]);
    }


    public function runDelete()
    {

        $PostItem  =  PostItem::find(request()->id);
        if ($PostItem) $PostItem->delete();

        return response()->json(['message' => 'PostItem deleted']);
    }

    public function runEdit()
    {
        $PostItem  =  PostItem::find(request()->id);
        $view  =  view('dashboard.website.templates.create-post', ['post' => $PostItem])
            ->render();
        return response()->json(['view' => $view]);
    }
}
