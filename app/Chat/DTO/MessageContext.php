<?php

namespace App\Chat\DTO;

use App\Models\Message;
use App\Models\User;

class MessageContext
{
    public function __construct(
        public readonly Message $message,
        public readonly ?User $user,
        public readonly string $senderIdentifier,
        public readonly ?string $senderName,
        public readonly ?string $text,
        public readonly array $payload,
    ) {}
}
