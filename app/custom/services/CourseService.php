<?php

namespace App\custom\services;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CourseService
{
    /**
     * Create a new course
     */
    public function create(Request $request): Course
    {
        $data = $this->validate($request);
        $data['is_active'] =  $request->boolean('is_active');
        $data['is_featured'] =  $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $data['image'] = storeImage($request, 'image', true, 'assets/images/courses');
        }

        return Course::create($data);
    }

    /**
     * Update an existing course
     */
    public function update(Request $request, Course $course): Course
    {
        $data = $this->validate($request, $course->id);
        $data['is_active'] =  $request->boolean('is_active');
         $data['is_featured'] =  $request->boolean('is_featured');
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($course->image && File::exists(storage_path('app/public/' . $course->image))) {
                File::delete(storage_path('app/public/' . $course->image));
            }

            $data['image'] = storeImage($request, 'image', true, 'assets/images/courses');
        }

        $course->update($data);
        return $course;
    }

    /**
     * Delete a course and its image
     */
    public function delete(Course $course): bool
    {
        if ($course->image && File::exists(storage_path('app/public/' . $course->image))) {
            File::delete(storage_path('app/public/' . $course->image));
        }

        return $course->delete();
    }

    /**
     * Validate input manually using Validator
     */
    protected function validate(Request $request, $courseId = null): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:100|unique:courses,code,' . $courseId,
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'credits' => 'required|integer|min:1',
            'department_id' => 'nullable|exists:departments,id',
            'duration' => 'nullable|string|max:100',
            'level' => 'required',
            'menu_group'=>'required|string',
            'is_active' => 'required',
            'is_featured' => 'required',
            'capacity' => 'nullable|integer|min:1',
            'fee' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|max:2048'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }
}
