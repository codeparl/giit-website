<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Traits\PostManagerActions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class HomeSlide extends ModelManager
{
    use PostManagerActions;
    // Path to your JSON file (adjust as needed)
    public function __construct(private $filePath  = null)
    {
        $this->filePath = storage_path('app/private/json/slides/header.json');
    }
    public function runCreate()
    {

        $view  =  view('dashboard.website.templates.create-slide')->render();
        return response()->json(['view' => $view]);
    }

    public function runList()
    {
        $view  =  view(
            'dashboard.website.templates.all-slides',
            ['slides' => loadjson('slides/header')]
        )->render();
        return response()->json(['view' => $view]);
    }

    public function runSubmit()
    {
        $request =  request();

        // Validate the incoming request
        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // image validation
            'text' => 'required|string',
            'url' => 'required|string',
            'active' => "required",
            'url_text' => 'required',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }



        // Read existing slides or create empty array if file doesn't exist
        $slides = [];
        if (!File::exists($this->filePath)){
            //create the file
            File::put($this->filePath, json_encode($slides, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
        }

        if (File::exists($this->filePath)) {
            $slides = json_decode(File::get($this->filePath), true);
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
            if ($request->has('id')) {
                $path  = storage_path('app/public/' . $slides[$request->id]['image']);
                if (file_exists($path)) {
                    File::delete($path);
                }
            }
        }
        // Create new slide data

        $newSlide = [
            'title' => $request->input('title'),
            'text' => $request->input('text'),
            'active' => $request->boolean('active'),
            'action' => [
                'url_text' => $request->input('url_text'),
                'url' => $request->input('url'),
                'name' => 'view',
            ]
        ];

        //make sure image key available
        if (!$request->has('id')  && !$request->hasFile('image'))
            $newSlide['image'] = '';

        if ($request->hasFile('image'))
            $newSlide['image'] = $imagePath;

        if ($request->has('id')) {
            //get prev image
            if (!$request->hasFile('image'))
                $newSlide['image'] = $slides[$request->id]['image'];
            //update this slide
            $slides[$request->id]  = $newSlide;
        } else
            // Add the new slide to the array
            $slides[] = $newSlide;

        // Save back to the JSON file
        try {
            File::put($this->filePath, json_encode($slides, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));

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


    public function runDelete()
    {

        $slides =    loadJson('slides/header');
        unset($slides[request()->id]);
        try {
            File::put($this->filePath, json_encode($slides, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));

            return response()->json([
                'success' => true,
                'message' => 'Slide deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete slide: ' . $e->getMessage()
            ], 500);
        }


        return response()->json(['message' => 'News deleted']);
    }

    public function runEdit()
    {

        $data =    loadJson('slides/header');
        $slide = $data[request()->id];
        $slide['id']  = request()->id;
        $slide['url'] = $slide['action']['url'];
        $slide['url_text'] = $slide['action']['url_text'];
        $view  =  view('dashboard.website.templates.create-slide', ['slide' => $slide])
            ->render();
        return response()->json(['view' => $view]);
    }
}
