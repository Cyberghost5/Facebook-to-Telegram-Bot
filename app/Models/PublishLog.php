<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublishLog extends Model
{
    protected $fillable = [
        'telegram_message_id',
        'facebook_post_id',
        'status',
        'error_message',
        'response_data',
        'attempted_at',
    ];

    protected $casts = [
        'response_data' => 'array',
        'attempted_at' => 'datetime',
    ];

    public function telegramMessage(): BelongsTo
    {
        return $this->belongsTo(TelegramMessage::class);
    }
}
