<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Services\FacilityService;
use App\custom\Traits\PostManagerActions;
use App\Models\Facility as FacilityPost;
use Illuminate\Support\Facades\File;

class Facility extends ModelManager
{
    use PostManagerActions;

    /**
     * Store or update facility data
     */
    public function runSubmit()
    {
        $request = request();
        $facilityService = new FacilityService;

        if ($request->has('id')) {
            $facilityService->update($request, FacilityPost::find($request->id));
            return response()->json([
                'message' => 'Facility updated successfully'
            ], 201);
        }

        $facilityService->create($request);
        return response()->json([
            'message' => 'Facility stored successfully'
        ], 201);
    }

    /**
     * Load the form view for creating a facility
     */
    public function runCreate()
    {
        $view = view('dashboard.website.templates.create_facility')->render();
        return response()->json(['view' => $view]);
    }

    /**
     * List all facilities
     */
    public function runList()
    {
        $view = view(
            'dashboard.website.templates.all_facilities',
            ['facilities' => FacilityPost::paginate(10)]
        )->render();

        return response()->json(['view' => $view]);
    }

    /**
     * Delete a facility
     */
    public function runDelete()
    {
        (new FacilityService)->delete(FacilityPost::find(request()->id));

        return response()->json(['message' => 'Facility deleted']);
    }

    /**
     * Load the form view for editing a facility
     */
    public function runEdit()
    {
        $facility = FacilityPost::find(request()->id);
        $view = view('dashboard.website.templates.create_facility', ['facility' => $facility])
            ->render();

        return response()->json(['view' => $view]);
    }
}
