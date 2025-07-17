<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Traits\PostManagerActions;
use App\Models\Staff as StaffPost;
use Illuminate\Support\Facades\File;

class Staff extends ModelManager
{
    use PostManagerActions;


    public function runSubmit()
    {
        //store the submitted StaffPost data
        // Validate incoming request
        $request =  request();


        $validated = $request->validate([
            'first_name' => 'required|string|max:500',
            'last_name' => 'required|string',
            'email' => 'required|email',
            'status' => 'required|string',
            'phone' => 'nullable|numeric',
            'position' => 'nullable|string',
            'hire_date' => 'required|date',
            'department_id' => 'nullable|numeric',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // photo validation
        ]);

        if ($request->has('id'))
            $StaffPost  =  StaffPost::find($request->id);
        else
            $StaffPost = new StaffPost();
        // Handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = storeImage($request, 'photo', true, 'assets/images/Staff');
            if ($request->has('id') && $StaffPost->photo) {
                $filePath = storage_path('app/public/' . $StaffPost->photo);
                if (file_exists($filePath)) {
                    File::delete($filePath);
                }
            }
        }

        // Store the StaffPost

        $StaffPost->first_name = $validated['first_name'];
        $StaffPost->last_name = $validated['last_name'];
        $StaffPost->email = $validated['email'];
        $StaffPost->status = $validated['status'];
        $StaffPost->phone = $validated['phone'] ?? '';
        $StaffPost->position = $validated['position'];
        $StaffPost->hire_date = $validated['hire_date'];
        $StaffPost->department_id = $validated['department_id'] ?? '';
        $StaffPost->bio = $validated['bio'] ?? '';
        $StaffPost->photo = $photoPath ?? $StaffPost->photo;

        if ($request->has('id')):

            $StaffPost->photo = $photoPath ?? $StaffPost->photo;
            $StaffPost->update();
            return response()->json([
                'message' => 'Post  updated successfully',
                'newsItem' => $StaffPost
            ], 201);
        endif;
        $StaffPost->photo = $photoPath ?? null;
        $StaffPost->save();

        return response()->json([
            'message' => 'Post stored successfully',
            'StaffPost' => $StaffPost
        ], 201);
    }


    public function runCreate()
    {

        $view  =  view('dashboard.website.templates.create-staff')->render();
        return response()->json(['view' => $view]);
    }

    public function runList()
    {
        $view  =  view(
            'dashboard.website.templates.all-staff',
            ['staffs' => StaffPost::get()]
        )->render();
        return response()->json(['view' => $view]);
    }


    public function runDelete()
    {

        $StaffPost  =  StaffPost::find(request()->id);
        if ($StaffPost) $StaffPost->delete();

        return response()->json(['message' => 'Staff deleted']);
    }

    public function runEdit()
    {
        $StaffPost  =  StaffPost::find(request()->id);
        $view  =  view('dashboard.website.templates.create-staff', ['staff' => $StaffPost])
            ->render();
        return response()->json(['view' => $view]);
    }
}
