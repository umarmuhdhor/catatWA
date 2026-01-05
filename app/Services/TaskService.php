<?php

namespace App\Services;

use App\Chat\DTO\TaskDraft;
use App\Models\Task;
use App\Models\User;

class TaskService
{
    public function createFromDraft(User $user, TaskDraft $draft, int $createdFromMessageId): Task
    {
        return Task::create([
            'user_id' => $user->id,
            'title' => $draft->title,
            'description' => $draft->description,
            'deadline_at' => $draft->deadlineAt,
            'status' => $draft->status,
            'source' => $draft->source,
            'created_from_message_id' => $createdFromMessageId,
        ]);
    }
}
