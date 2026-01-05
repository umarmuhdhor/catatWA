<?php

namespace App\Chat\DTO;

use App\Enums\TaskStatus;
use App\Enums\SourceType;
use Carbon\CarbonInterface;

class TaskDraft
{
    public function __construct(
        public string $title,
        public ?string $description = null,
        public ?CarbonInterface $deadlineAt = null,
        public TaskStatus $status = TaskStatus::PENDING,
        public SourceType $source = SourceType::WA,
    ) {}
}
