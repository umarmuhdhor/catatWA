<?php

namespace App\Models;

use App\Enums\SourceType;
use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'deadline_at',
        'status',
        'source',
        'created_from_message_id',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'deadline_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'status' => TaskStatus::class,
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
