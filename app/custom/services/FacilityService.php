<?php

namespace App\custom\Services;

use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class FacilityService
{
    /**
     * Create a new facility
     */
    public function create(Request $request): Facility
    {
        $data = $this->validate($request);
        $data['is_active'] =  request()->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = storeImage($request, 'image', true, 'assets/images/facilities');
        }

        return Facility::create($data);
    }

    /**
     * Update an existing facility
     */
    public function update(Request $request, Facility $facility): Facility
    {
        $data = $this->validate($request, $facility->id);
        $data['is_active'] = request()->boolean('is_active');

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($facility->image && File::exists(storage_path('app/public/' . $facility->image))) {
                File::delete(storage_path('app/public/' . $facility->image));
            }

            $data['image'] = storeImage($request, 'image', true, 'assets/images/facilities');
        }

        $facility->update($data);
        return $facility;
    }

    /**
     * Delete a facility and its image
     */
    public function delete(Facility $facility): bool
    {
        if ($facility->image && File::exists(storage_path('app/public/' . $facility->image))) {
            File::delete(storage_path('app/public/' . $facility->image));
        }

        return $facility->delete();
    }

    /**
     * Validate facility input
     */
    protected function validate(Request $request, $facilityId = null): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'position' => 'nullable|integer|min:0',
            'is_active' => 'required',
            'image' => 'nullable|image|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }
}
