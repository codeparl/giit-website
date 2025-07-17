<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Traits\PostManagerActions;
use App\Models\NewsItem;
use Illuminate\Support\Facades\File;

class News extends ModelManager
{
 use PostManagerActions;

    public function runCreate(){

       $view  =  view('dashboard.website.templates.create-news')->render();
        return response()->json(['view'=>$view]);
    }

  public function runList(){
       $view  =  view('dashboard.website.templates.all-news',
       ['newsItems'=>newsItem::get()])->render();
        return response()->json(['view'=>$view]);
    }

    public function runSubmit(){
    $request =  request();
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'summary' => 'required|string',
        'date' => 'required|date',
        'author' => 'required|string|max:255',
        'content' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // image validation
    ]);
    // Store the newsItem
    if($request->has('id'))
     $newsItem  =  NewsItem::find($request->id);
    else
    $newsItem = new NewsItem();
    // Handle image upload
    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = storeImage($request,'image',true,'assets/images/news');
        if($request->has('id') && $newsItem->image) {
            $filePath = storage_path('app/public/'.$newsItem->image);
            if (file_exists($filePath)) {
                File::delete($filePath);
            }
        }
    }

    $newsItem->title = $validated['title'];
    $newsItem->summary = $validated['summary'];
    $newsItem->date = $validated['date'];
    $newsItem->author = $validated['author'];
    $newsItem->content = $validated['content'] ?? '';


    if($request->has('id')):

    $newsItem->image = $imagePath ?? $newsItem->image;
    $newsItem->update();
     return response()->json([
        'message' => 'News  updated successfully',
        'newsItem' => $newsItem
    ], 201);
    endif;
    $newsItem->image = $imagePath ?? null;
    $newsItem->save();


    return response()->json([
        'message' => 'News  stored successfully',
        'newsItem' => $newsItem
    ], 201);

    }


    public function runDelete(){

   $event  =  NewsItem::find(request()->id);
   if($event) $event->delete();

        return response()->json(['message'=>'News deleted']);
    }

    public function runEdit(){
$newsItem  =  NewsItem::find(request()->id);
$view  =  view('dashboard.website.templates.create-news',['newsItem'=>$newsItem])
->render();
return response()->json(['view'=>$view]);

    }
}
