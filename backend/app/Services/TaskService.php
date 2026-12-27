<?php

namespace App\Services;

use App\DTOs\CreateTaskDTO;
use App\Models\Task;

class TaskService
{

    public function getAll(string $creator)
    {
        return $tasks = Task::where('creator', $creator)->getAll();
    }

    public function create(CreateTaskDTO $dto)
    {
        return Task::create([
            'creator' => $dto->creator,
            'title' => $dto->title,
            'description' => $dto->description,
            'repeat' => $dto->repeat,
            'period' => $dto->period,
        ]);
    }
}
