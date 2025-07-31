<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Traits\PostManagerActions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class HomeSlide extends ModelManager
{
 use PostManagerActions;

     public function runCreate(){

       $view  =  view('dashboard.website.templates.create-slide')->render();
        return response()->json(['view'=>$view]);
    }

  public function runList(){
       $view  =  view('dashboard.website.templates.all-slides',
       ['slides'=>loadjson('slides/header')])->render();
        return response()->json(['view'=>$view]);
    }

    public function runSubmit(){
    $request =  request();

         // Validate the incoming request
        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
         'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // image validation
            'text' => 'required|string',
            'url' => 'required|string',
            'active'=>"required",
            'url_text' => 'required',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Path to your JSON file (adjust as needed)
        $filePath = storage_path('app/private/json/slides/header.json');

        // Read existing slides or create empty array if file doesn't exist
        $slides = [];
        if (File::exists($filePath)) {
            $slides = json_decode(File::get($filePath), true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error reading existing slides data'
                ], 500);
            }
        }
        $imagePath  = '';
         if ($request->hasFile('image')) {
            $imagePath = storeImage($request, 'image', true, 'assets/images/slides');
            if ($request->has('update')) {
                $filePath = storage_path('app/public/');
                if (file_exists($filePath)) {
                    File::delete($filePath);
                }
            }
        }
        // Create new slide data
        $newSlide = [
            'title' => $request->input('title'),
            'image' => $imagePath ,
            'text' => $request->input('text'),
            'active'=>$request->boolean('active'),
            'action' => [
                'text' => $request->input('url_text'),
                'url' => $request->input('url'),
                'name' => 'view',
            ]
        ];

        // Add the new slide to the array
        $slides[] = $newSlide;

        // Save back to the JSON file
        try {
            File::put($filePath, json_encode($slides,JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));

            return response()->json([
                'success' => true,
                'message' => 'Slide added successfully',
                'slide' => $newSlide
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save slide: ' . $e->getMessage()
            ], 500);
        }


    return response()->json([
        'message' => 'News  stored successfully',

    ], 201);

    }


    public function runDelete(){

  // if($event) $event->delete();

        return response()->json(['message'=>'News deleted']);
    }

    public function runEdit(){

     $data =    loadJson('slides/header');
     $slide = null;
     foreach($data as $key => $_slide){
    if(strtolower(trim($_slide['title'])) == strtolower(trim(request()->id)) )
        $slide  =  $_slide;
        break;
     }



$view  =  view('dashboard.website.templates.create-slide',['slide'=>$slide])
->render();
return response()->json(['view'=>$view]);

    }

}
