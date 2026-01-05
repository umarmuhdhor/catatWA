<?php

namespace App\Models;

use App\Enums\SourceType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiNote extends Model
{
    protected $fillable = [
        'user_id',
        'kind',
        'content',
        'source',
        'created_from_message_id',
        'meta_json',
    ];

    protected $casts = [
        'meta_json' => 'array',
        'source' => SourceType::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function createdFromMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'created_from_message_id');
    }
}
