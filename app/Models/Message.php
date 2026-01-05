<?php

namespace App\Models;

use App\Enums\MessageDirection;
use App\Enums\ParseIntent;
use App\Enums\ParseStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Message extends Model
{
    protected $fillable = [
        'whatsapp_account_id',
        'channel',
        'direction',
        'sender_identifier',
        'sender_name',
        'raw_text',
        'provider_message_id',
        'provider_inbox_id',
        'dedupe_hash',
        'parsed_intent',
        'parse_status',
        'parse_error',
        'meta_json',
        'parsed_at',
        'processed_at',
    ];

    protected $casts = [
        'direction' => MessageDirection::class,
        'parsed_intent' => ParseIntent::class,
        'parse_status' => ParseStatus::class,
        'meta_json' => 'array',
        'parsed_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    public function whatsappAccount(): BelongsTo
    {
        return $this->belongsTo(WhatsAppAccount::class);
    }

    // Kalau 1 message membuat 1 task (MVP)
    public function createdTask(): HasOne
    {
        return $this->hasOne(Task::class, 'created_from_message_id');
    }

    public function createdExpense(): HasOne
    {
        return $this->hasOne(Expense::class, 'created_from_message_id');
    }
}
