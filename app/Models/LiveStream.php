<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LiveStream extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'stream_key',
        'playback_url',
        'is_live',
        'started_at',
        'ended_at'
    ];

    protected $casts = [
        'is_live' => 'boolean',
        'started_at' => 'datetime',
        'ended_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function chatMessages(): HasMany
    {
        return $this->hasMany(LiveChatMessage::class);
    }
}
