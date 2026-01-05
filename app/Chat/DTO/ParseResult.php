<?php

namespace App\Chat\DTO;

class ParseResult
{
    public function __construct(
        public string $status, // OK | NEEDS_INPUT | FAILED
        public ?string $error = null,
        public array $missing = [],
        public ?TaskDraft $task = null,
        public ?ExpenseDraft $expense = null,
        public ?array $ai = null,
    ) {}

    public static function okTask(TaskDraft $draft): self
    {
        return new self(status: 'OK', task: $draft);
    }

    public static function okExpense(ExpenseDraft $draft): self
    {
        return new self(status: 'OK', expense: $draft);
    }

    public static function needs(array $missing, ?string $error = null): self
    {
        return new self(status: 'NEEDS_INPUT', missing: $missing, error: $error);
    }

    public static function fail(string $error): self
    {
        return new self(status: 'FAILED', error: $error);
    }
}
