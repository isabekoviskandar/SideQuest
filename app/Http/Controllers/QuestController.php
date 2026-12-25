<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateQuestRequest;
use App\Http\Requests\UpdateQuestRequest;
use App\Services\QuestService;

class QuestController extends Controller
{
    protected $service;

    public function __construct(QuestService $questService)
    {
        $this->service = $questService;
    }

    public function index()
    {
        return $this->service->index();
    }

    public function getUserQuests()
    {
        return $this->service->getUserQuest();
    }

    public function create(CreateQuestRequest $request)
    {
        return $this->service->create($request);
    }

    public function update(UpdateQuestRequest $request, $id)
    {
        return $this->service->update($request, $id);
    }

    public function delete($id)
    {
        return $this->service->delete($id);
    }

    public function joinToquest($questId)
    {
        return $this->service->joinToquest($questId);
    }
}
