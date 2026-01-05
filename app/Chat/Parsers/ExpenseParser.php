<?php

namespace App\Chat\Parsers;

use App\Chat\Contracts\ParserInterface;
use App\Chat\DTO\ExpenseDraft;
use App\Chat\DTO\MessageContext;
use App\Chat\DTO\ParseResult;
use App\Chat\Support\AmountNormalizer;
use Carbon\Carbon;

class ExpenseParser implements ParserInterface
{
    public function parse(MessageContext $ctx): ParseResult
    {
        $text = trim((string) $ctx->text);
        if ($text === '') return ParseResult::fail('Empty message');

        foreach (config('chat_rules.expense.create.patterns', []) as $pattern) {
            if (@preg_match($pattern, $text) && preg_match($pattern, $text, $m)) {
                $amountRaw = (string)($m['amount'] ?? '');
                $category = trim((string)($m['category'] ?? ''));
                $note = isset($m['note']) ? trim((string)$m['note']) : null;

                $amount = AmountNormalizer::toRupiahInt($amountRaw);

                $missing = [];
                if (!$amount) $missing[] = 'amount';
                if ($category === '') $missing[] = 'category';

                if ($missing) {
                    return ParseResult::needs($missing, 'Data pengeluaran kurang.');
                }

                $draft = new ExpenseDraft(
                    amount: $amount,
                    category: $category,
                    spentOn: Carbon::now(), // date akan dipotong cast 'date'
                    note: $note ?: null
                );

                return ParseResult::okExpense($draft);
            }
        }

        return ParseResult::fail('Format pengeluaran tidak dikenali.');
    }
}
