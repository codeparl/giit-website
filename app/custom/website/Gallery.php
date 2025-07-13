<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Services\GalleryService;
use App\custom\Traits\PostManagerActions;
use App\Models\Gallery as ModelsGallery;


class Gallery extends ModelManager
{
    use PostManagerActions;
    public function runUpload()
    {

     ( new  GalleryService)->create(request());
    return response()->json(['message' => 'Uploaded successfully']);

    }

      public function runAdd()
    {

        $view  =  view('dashboard.website.templates.add-gallery')->render();
        return response()->json(['view' => $view]);
    }


    public function runList()
    {

    $perPage = 10;

    $data = ModelsGallery::latest()->paginate($perPage);

    if (request()->has('page')) {
        return response()->json([
            'galleries' => $data->items(), // just items
            'pagination' => (string) $data->links(), // optional: include links if needed
            'current_page' => $data->currentPage(),
            'last_page' => $data->lastPage()
        ]);
    }

    $view = view('dashboard.website.templates.all-galleries', [
        'galleries' => $data
    ])->render();

    return response()->json(['view' => $view]);
    }




   public function runDelete()
{

    $deleted  = ( new  GalleryService)->delete(ModelsGallery::find(request()->id));

return response()->json(['success'=>$deleted ]) ;

}
}
