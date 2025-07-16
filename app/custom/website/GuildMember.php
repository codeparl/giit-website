<?php

namespace App\custom\website;

use App\custom\interfaces\ModelManager;
use App\custom\Services\GuildService;
use App\custom\Traits\PostManagerActions;
use App\Models\GuildMember as GuildPost;

class GuildMember extends ModelManager
{
    use PostManagerActions;

    /**
     * Submit new or updated guild member.
     */
    public function runSubmit()
    {
        $request = request();
        $service = new GuildService;

        if ($request->has('id')) {
            $service->update($request, GuildPost::find($request->id));
            return response()->json(['message' => 'Guild member updated successfully'], 201);
        }

        $service->create($request);
        return response()->json(['message' => 'Guild member stored successfully'], 201);
    }

    /**
     * Show form to create a new guild member.
     */
    public function runCreate()
    {
        $view = view('dashboard.website.templates.create-guild-member')->render();
        return response()->json(['view' => $view]);
    }

    /**
     * Show paginated list of all guild members.
     */
    public function runList()
    {
        $view = view('dashboard.website.templates.all-guild-members', [
            'guildMembers' => GuildPost::orderBy('order')->get()
        ])->render();

        return response()->json(['view' => $view]);
    }

    /**
     * Delete a guild member.
     */
    public function runDelete()
    {
        (new GuildService)->delete(GuildPost::find(request()->id));
        return response()->json(['message' => 'Guild member deleted']);
    }

    /**
     * Edit an existing guild member.
     */
    public function runEdit()
    {
        $guildMember = GuildPost::find(request()->id);
        $view = view('dashboard.website.templates.create-guild-member', [
            'guildMember' => $guildMember
        ])->render();

        return response()->json(['view' => $view]);
    }
}
