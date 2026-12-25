<?php

namespace App\Services;

use App\Http\Requests\CreateQuestRequest;
use App\Models\Quest;
use App\Models\UserQuest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class QuestService
{
    public function index()
    {
        $quests = Quest::where('status', 'active')->with('owner', 'members')->get();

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

    public function joinToquest($questId)
    {
        $userId = Auth::id();

        $quest = Quest::findOrFail($questId);

        $quest = Quest::whereKey($quest->id)->lockForUpdate()->firstOrFail();

        if ($quest->status !== 'active' && $quest->status !== 'open') {
            return response()->json([
                'message' => 'This quest is not open for joining',
            ]);
        }

        if (Carbon::parse($quest->starts_at)->isPast()) {
            return response()->json([
                'message' => 'This quest already started',
            ]);
        }

        $existing = UserQuest::where('quest_id', $quest->id)
            ->where('user_id', $userId)
            ->first();

        if ($existing && $existing->status !== 'canceled') {
            return response()->json([
                'message' => 'You have already joined this quest',
            ]);
        }

        $isTaken = UserQuest::where('quest_id', $quest->id)
            ->whereIn('status', ['joined', 'attended'])
            ->count();

        if ($isTaken >= $quest->max_people) {
            return response()->json([
                'message' => 'This quest is full for joining',
            ]);
        }

        UserQuest::updateOrCreate(
            ['quest_id' => $quest->id, 'user_id' => $userId],
            ['status' => 'joined', 'joined_at' => now()],
        );

        return response()->json(
            [
                'message' => 'Successfully joined the quest',
                'spots_left' => $quest->max_people,
            ],
            201,
        );
    }
}
