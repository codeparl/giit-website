<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Traits\PostManagerActions;
use Illuminate\Http\Request;
use App\Models\Page as PostPage;

class Page extends ModelManager
{
 use PostManagerActions;
	public function store(Request $request)
	{
		// Implement the logic to store data
	}

	public function getAll()
	{
		// Implement the logic to retrieve all data
	}

	public function update(Request $request, $id)
	{
		// Implement the logic to update data by ID
	}

    public function runCreate(){
        $data  =  request()->all();
        $data['sections'] =  json_encode([]);
       $page =  PostPage::create($data);
        return response()->json( $page);
    }

    public function runNew(){

       $view  =  view('dashboard.website.page')->render();
        return response()->json(['view'=>$view]);
    }

      public function runEdit(){

        $page =  PostPage::find(request()->input('id'));
       $view  =  view('dashboard.website.page-edit',['page'=>$page])->render();
        return response()->json(['view'=>$view ]);
    }

     public function runAllPages(){
       $view  =  view('dashboard.website.allpages',['pages'=>PostPage::get()])->render();
        return response()->json(['view'=>$view]);
    }

    //save section
    public function runSaveSection(){
        $data = request()->all();
        $page = PostPage::find($data['page']);
        if($page){
            $sections = $page->sections;
            $sections[$data['sectionId']] = [
                'data'=>$data['data'],
                'section'=>$data['sectionId']
            ];

            $page->update(['sections'=>json_encode($sections)]);
            $page->save();
            return response()->json(['status' => 'success', 'message' => 'Section saved successfully']);
        }
        return response()->json(['status' => 'error', 'message' => 'Page not found'], 404);
    }

    //declare fucntion to store the image from the editor
    public function runUploadImage()
    {
        $file = request()->file('editor_image');
        if ($file) {
            $path = $file->store('assets/editor', 'public');
            return response()->json(['success' => 1, 'file'=>[
                'url' => asset($path)
            ]]);
        }
        return response()->json(['status' => 'error', 'message' => 'File upload failed'], 400);
    }


    public function runDelete(){

   $page  =  PostPage::find(request()->id);
   if($page) $page->delete();

        return response()->json(['message'=>'page deleted']);
    }
}
