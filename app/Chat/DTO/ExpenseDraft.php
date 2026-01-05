<?php

namespace App\Chat\DTO;

use App\Enums\SourceType;
use Carbon\CarbonInterface;

class ExpenseDraft
{
    public function __construct(
        public int $amount,
        public string $category,
        public ?CarbonInterface $spentOn = null, // date
        public ?string $note = null,
        public SourceType $source = SourceType::WA,
    ) {}
}
