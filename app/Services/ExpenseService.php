<?php

namespace App\Services;

use App\Chat\DTO\ExpenseDraft;
use App\Models\Expense;
use App\Models\User;

class ExpenseService
{
    public function createFromDraft(User $user, ExpenseDraft $draft, int $createdFromMessageId): Expense
    {
        return Expense::create([
            'user_id' => $user->id,
            'amount' => $draft->amount,
            'category' => $draft->category,
            'spent_on' => $draft->spentOn?->toDateString(),
            'note' => $draft->note,
            'source' => $draft->source,
            'created_from_message_id' => $createdFromMessageId,
        ]);
    }
}
