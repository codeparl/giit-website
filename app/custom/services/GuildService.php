<?php

namespace App\custom\Services;

use App\Models\GuildMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class GuildService
{
    /**
     * Create a new guild member.
     */
    public function create(Request $request): GuildMember
    {
        $data = $this->validate($request);
        $data['is_active'] =  $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = storeImage($request, 'image', true, 'assets/images/guild');
        }

        return GuildMember::create($data);
    }

    /**
     * Update an existing guild member.
     */
    public function update(Request $request, GuildMember $guildMember): GuildMember
    {
        $data = $this->validate($request, $guildMember->id);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($guildMember->image && File::exists(storage_path('app/public/' . $guildMember->image))) {
                File::delete(storage_path('app/public/' . $guildMember->image));
            }

            $data['image'] = storeImage($request, 'image', true, 'assets/images/guild');
        }

        $guildMember->update($data);
        return $guildMember;
    }

    /**
     * Delete a guild member and their image.
     */
    public function delete(GuildMember $guildMember): bool
    {
        if ($guildMember->image && File::exists(storage_path('app/public/' . $guildMember->image))) {
            File::delete(storage_path('app/public/' . $guildMember->image));
        }

        return $guildMember->delete();
    }

    /**
     * Validate input manually using Validator.
     */
    protected function validate(Request $request, $guildMemberId = null): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:100',
            'bio' => 'nullable|string',
            'is_active' => 'required',
            'order' => 'nullable|integer|min:1',
            'image' => 'nullable|image|max:2048'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }
}
