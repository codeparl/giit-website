<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Traits\PostManagerActions;
use App\Models\EventItem;
use Illuminate\Support\Facades\File;

class Event extends ModelManager
{
    use PostManagerActions;


    public function runSubmit()
    {
        //store the submitted event data
        // Validate incoming request
        $request =  request();
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'start' => 'required|date',
            'end' => 'nullable|date',
            'location' => 'required|string|max:255',
            'summary' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // image validation
        ]);

        if ($request->has('id'))
            $event  =  EventItem::find($request->id);
        else
            $event = new EventItem();
        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = storeImage($request, 'image', true, 'assets/images/events');
            if ($request->has('id') && $event->image)
                File::delete(storage_path('app/public/' . $event->image));
        }

        // Store the event

        $event->title = $validated['title'];
        $event->start = $validated['start'];
        $event->end = $validated['end'] ?? null;
        $event->location = $validated['location'];
        $event->summary = $validated['summary'] ?? null;


        if ($request->has('id')):

            $event->image = $imagePath ?? $event->image;
            $event->update();
            return response()->json([
                'message' => 'Event  updated successfully',
                'newsItem' => $event
            ], 201);
        endif;
        $event->image = $imagePath ?? null;
        $event->save();

        return response()->json([
            'message' => 'Event stored successfully',
            'event' => $event
        ], 201);
    }


    public function runCreate()
    {

        $view  =  view('dashboard.website.templates.create-event')->render();
        return response()->json(['view' => $view]);
    }

    public function runList()
    {
        $view  =  view(
            'dashboard.website.templates.all-events',
            ['events' => EventItem::get()]
        )->render();
        return response()->json(['view' => $view]);
    }


    public function runDelete()
    {

        $event  =  EventItem::find(request()->id);
        if ($event) $event->delete();

        return response()->json(['message' => 'event deleted']);
    }

    public function runEdit()
    {
        $eventItem  =  EventItem::find(request()->id);
        $view  =  view('dashboard.website.templates.create-event', ['eventItem' => $eventItem])
            ->render();
        return response()->json(['view' => $view]);
    }
}
