<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Traits\PostManagerActions;
use App\Models\Department as DepartmentPost;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class Department extends ModelManager
{
    use PostManagerActions;


    public function runSubmit()
    {
        //store the submitted AlumnusPost data
        // Validate incoming request
        $request =  request();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'string',
            'head' => 'nullable|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // image validation
        ]);

        if ($request->has('id')){
            $departmentPost  =  DepartmentPost::find($request->id);
            $prev_name  =  $departmentPost->name;
        }

        else
            $departmentPost = new DepartmentPost();
        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = storeImage($request, 'image', true, 'assets/images/departments');
            if ($request->has('id') && $departmentPost->image) {
                $filePath = storage_path('app/public/' . $departmentPost->image);
                if (file_exists($filePath)) {
                    File::delete($filePath);
                }
            }
        }


        $departmentPost->name = $validated['name'];
        $departmentPost->description = $validated['description'];
        $departmentPost->head = $validated['head'];
        $departmentPost->content = $validated['content'] ?? null;


        if ($request->has('id')):
            $departmentPost->image = $imagePath ?? $departmentPost->image;
            $departmentPost->update();
          $modified =   $this->updateMenu([
                'name' => $departmentPost->name,
                'route_base' => 'departments',
                'parent_label' => 'Departments',
                'action' => 'departments',
                'id' => $departmentPost->id,
                'old_name' => $prev_name // Only needed when renaming
            ]);
            return response()->json([
                '$prev_name'=>$prev_name,
                '$modified'=>$modified,
                'message' => 'department  updated successfully'
            ], 201);
        endif;
        $departmentPost->image = $imagePath ?? null;
        $departmentPost->save();

         $this->updateMenu([
                'name' => $departmentPost->name,
                'route_base' => 'departments',
                'action' => 'departments',
                'id' => $departmentPost->id
            ]);
        return response()->json([
            'message' => 'department stored successfully'
        ], 201);
    }

    public function runCreate()
    {

        $view  =  view('dashboard.website.templates.create-department')->render();
        return response()->json(['view' => $view]);
    }


    public function runList()
    {
        $view  =  view(
            'dashboard.website.templates.all-department',
            ['departments' => DepartmentPost::get()]
        )->render();
        return response()->json(['view' => $view]);
    }


    public function runDelete()
    {

        $department  =  DepartmentPost::find(request()->id);
        $menu =   $this->updateMenu([
                'delete'=>true,
                'parent_labels' => ['Departments'],
                'old_name' => $department->name
            ]);
        if ($department) $department->delete();

        return response()->json(['message' => ' deleted','menu'=>$menu]);
    }

    public function runEdit()
    {
        $departmentPost  =  DepartmentPost::find(request()->id);
        $view  =  view('dashboard.website.templates.create-department', ['department' => $departmentPost])
            ->render();
        return response()->json(['view' => $view]);
    }
}
