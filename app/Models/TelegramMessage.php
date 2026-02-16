<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TelegramMessage extends Model
{
    protected $fillable = [
        'telegram_message_id',
        'channel_id',
        'content',
        'media_type',
        'media_files',
        'media_group_id',
        'views',
        'telegram_date',
        'status',
        'auto_publish',
        'post_to_instagram',
        'published_at',
        'facebook_post_id',
        'instagram_post_id',
    ];

    protected $casts = [
        'media_files' => 'array',
        'telegram_date' => 'datetime',
        'published_at' => 'datetime',
        'auto_publish' => 'boolean',
    ];

    public function publishLogs(): HasMany
    {
        return $this->hasMany(PublishLog::class);
    }

    public function getMediaUrlsAttribute(): array
    {
        if (!$this->media_files || !is_array($this->media_files)) {
            return [];
        }

        return array_map(function ($fileId) {
            return route('telegram.media', ['fileId' => $fileId]);
        }, $this->media_files);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeAutoPublish($query)
    {
        return $query->where('auto_publish', true);
    }
}
