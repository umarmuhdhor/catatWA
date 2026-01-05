<?php

namespace App\Chat\Contracts;

use App\Chat\DTO\MessageContext;
use App\Chat\DTO\ParseResult;

interface ParserInterface
{
    public function parse(MessageContext $ctx): ParseResult;
}
