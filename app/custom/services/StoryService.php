<?php

namespace App\custom\Services;

use App\Models\Story;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class StoryService
{
    /**
     * Validate the testimonial data.
     */
    protected function validate(array $data): array
    {
        $validator = Validator::make($data, [
            'name'        => 'required|string|max:255',
            'position'    => 'required|string|max:255',
            'rating'      => 'required|integer|min:1|max:5',
            'story'       => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured' => 'nullable',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }

    /**
     * Store a new testimonial (story).
     */
    public function store(array $data): Story
    {
        $data = $this->validate($data);
        $data['is_featured'] = request()->boolean('is_featured') ? 1 : 0;

        if (isset($data['image'])) {
            $data['image'] = storeImage(request(), 'image', true, 'assets/images/stories');
        }

        return Story::create($data);
    }

    /**
     * Update an existing testimonial (story).
     */
    public function update(Story $testimonial, array $data): Story
    {
        $data = $this->validate($data);
        $data['is_featured'] = request()->boolean('is_featured') ? 1 : 0;
        if (isset($data['image'])) {
            if ($testimonial->image) {
                File::delete(storage_path('app/public/' . $testimonial->image));
            }

            $data['image'] = storeImage(request(), 'image', true, 'assets/images/stories');
        }

        $testimonial->update($data);

        return $testimonial;
    }

    /**
     * Delete a testimonial (story).
     */
    public function delete(Story $testimonial): void
    {
        if ($testimonial->image) {
            File::delete(storage_path('app/public/' . $testimonial->image));
        }

        $testimonial->delete();
    }
}
