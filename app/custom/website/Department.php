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

        if ($request->has('id'))
            $departmentPost  =  DepartmentPost::find($request->id);
        else
            $departmentPost = new DepartmentPost();
        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = storeImage($request, 'image', true, 'assets/images/departments');
            if ($request->has('id') && $departmentPost->image)
                File::delete(storage_path('app/public/' . $departmentPost->image));
        }

        // Store the AlumnusPost

        $departmentPost->name = $validated['name'];
        $departmentPost->description = $validated['description'];
        $departmentPost->head = $validated['head'];
        $departmentPost->content = $validated['content'] ?? null;


        if ($request->has('id')):
            $prev_name  =  $departmentPost->name;
            $departmentPost->image = $imagePath ?? $departmentPost->image;
            $departmentPost->update();
            return response()->json([
                'message' => 'department  updated successfully',
                'department' => $this->deleteAndUpdateMenu($departmentPost->name, $prev_name,$departmentPost->id)
            ], 201);
        endif;
        $departmentPost->image = $imagePath ?? null;
        $departmentPost->save();

        return response()->json([
            'message' => 'department stored successfully',
            'department' => $this->deleteAndUpdateMenu($departmentPost->name,'',$departmentPost->id)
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



    private function deleteAndUpdateMenu($name, $remove,$id, $delete=false,)
    {

        $menu  = loadJson('menu');
        foreach ($menu as $key => $items) {
            foreach ($items as $x => $sub) {
                if ($sub['label'] == 'Departments') {
                    if($delete){
                          $menu[$key][$x]['sub']['menu'] = array_filter($menu[$key][$x]['sub']['menu'], function ($value) use ($remove) {
                            return $value['label'] != $remove;
                        });
                        break;
                    }
                $item = Arr::first($menu[$key][$x]['sub']['menu'], function ($value) use ($remove) {
                        return $value['label'] == $remove;
                    });
                    if ($item == null) {
                        $menu[$key][$x]['sub']['menu'][] = [
                            "label" => $name,
                            "name" => "menu.primary.departments." . Str::studly($name),
                            "route" => "/departments/{title?}",
                            "action" => "departments",
                            "url" => "/departments/".Str::slug(str_replace('&', 'and', $name)).'?id='.$id
                        ];
                    }else{
                       //remove the menu items if exists
                        $menu[$key][$x]['sub']['menu'] = array_filter($menu[$key][$x]['sub']['menu'], function ($value) use ($remove) {
                            return $value['label'] != $remove;
                        });
                        $menu[$key][$x]['sub']['menu'][] = [
                            "label" => $name,
                            "name" => "menu.primary.departments." . Str::studly(str_replace('&', 'and', $name)),
                            "route" => "/departments/{title?}",
                            "action" => "departments",
                            "url" => "/departments/".Str::slug(str_replace('&', 'and', $name)).'?id='.$id
                        ];
                    }
                    break;
                }
            }
        }

      Storage::disk('local')->put('json/menu.json', json_encode($menu,JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT,));
    }

    public function runDelete()
    {

        $department  =  DepartmentPost::find(request()->id);
        $this->deleteAndUpdateMenu($department->name, $department->name,true);
        if ($department) $department->delete();

        return response()->json(['message' => 'event deleted']);
    }

    public function runEdit()
    {
        $departmentPost  =  DepartmentPost::find(request()->id);
        $view  =  view('dashboard.website.templates.create-department', ['department' => $departmentPost])
            ->render();
        return response()->json(['view' => $view]);
    }
}
