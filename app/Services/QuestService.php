<?php

namespace App\Services;

use App\Http\Requests\CreateQuestRequest;
use App\Models\Quest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class QuestService
{
    public function index()
    {
        $quests = Quest::where('status', 'active')->get();

        return response()->json([
            'quests' => $quests,
        ]);
    }

    public function getUserQuests()
    {
        $quests = Quest::where('owner_id', Auth::id())->get();

        return response()->json([
            'quests' => $quests,
        ]);
    }

    public function create(CreateQuestRequest $request)
    {
        $data = $request->validated();

        $data['owner_id'] = Auth::id();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request
                ->file('cover_image')
                ->store('cover_images', 'public');
        }

        $quest = Quest::create($data);

        return response()->json(
            [
                'message' => 'Quest created successfully.',
                'quest' => $quest,
            ],
            201,
        );
    }

    public function update(CreateQuestRequest $request, $id)
    {
        $quest = Quest::findOrFail($id);

        abort_if($quest->owner_id !== Auth::id(), 403, 'Unauthorized.');

        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            if ($quest->cover_image) {
                Storage::disk('public')->delete($quest->cover_image);
            }

            $data['cover_image'] = $request
                ->file('cover_image')
                ->store('cover_images', 'public');
        }

        $quest->update($data);

        return response()->json([
            'message' => 'Quest updated successfully.',
            'quest' => $quest->fresh(),
        ]);
    }

    public function delete($id)
    {
        $quest = Quest::findOrFail($id);
        abort_if($quest->owner_id !== Auth::id(), 403, 'Unauthorized.');

        if ($quest->cover_image) {
            Storage::disk('public')->delete($quest->cover_image);
        }

        $quest->delete();

        return response()->json([
            'message' => 'Quest deleted successfully.',
        ]);
    }

    public function getQuestsBasedUserLocation()
    {
        // TODO: Implement location-based filtering.
    }
}
