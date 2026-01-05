<?php

namespace App\Models;

use App\Enums\SourceType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Expense extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'category',
        'spent_on',
        'note',
        'source',
        'created_from_message_id',
    ];

    protected $casts = [
        'spent_on' => 'date',
        'source' => SourceType::class,
    ];

    protected static function booted(): void
    {
        static::creating(function (Expense $expense) {
            // default "hari ini" via app timezone
            if (empty($expense->spent_on)) {
                $expense->spent_on = Carbon::now()->toDateString();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function createdFromMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'created_from_message_id');
    }
}
