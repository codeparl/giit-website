<?php

namespace App\custom\services;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class GalleryService
{
    /**
     * Create a new gallery
     */
    public function create(Request $request): Gallery
    {
        $data = $this->validate($request);
      $filename  = storeImage(request(), 'image', true, 'assets/gallery');

      $entry = [
        'filename' => $filename,
        'url' => asset($filename),
        'category'=>$data['category'],
        'caption' =>$data['caption'] ?? '',
        'uploaded_at' => now()->toDateTimeString(),
    ];
        return Gallery::create($entry);
    }

    /**
     * Update an existing gallery
     */
    public function update(Request $request, Gallery $gallery): Gallery
    {
        $data = $this->validate($request, $gallery->id);
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($gallery->image && File::exists(storage_path('app/public/' . $gallery->image))) {
                File::delete(storage_path('app/public/' . $gallery->image));
            }

            $data['image'] = storeImage($request, 'image', true, 'assets/images/gallery');
        }

        $gallery->update($data);
        return $gallery;
    }

    /**
     * Delete a gallery and its image
     */
    public function delete(Gallery $gallery): bool
    {
        if ($gallery->filename && File::exists(storage_path('app/public/' . $gallery->filename))) {
            File::delete(storage_path('app/public/' . $gallery->filename));
        }

        return $gallery->delete();
    }

    /**
     * Validate input manually using Validator
     */
    protected function validate(Request $request, $galleryId = null): array
    {
        $rules = [
        'image' => 'required|image|max:2048',
        'caption' => 'nullable|string|max:255',
        'category' => 'nullable|string|max:255',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }
}
