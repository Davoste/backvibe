<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type', // image or video
        'media_url',
        'caption',
        'is_locked',
        'price', // token price if locked
        'expires_at',
    ];

    protected $casts = [
        'is_locked' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lockedPost()
    {
        return $this->hasOne(LockedPost::class);
    }

    public function unlocks()
    {
        return $this->hasMany(PostUnlock::class);
    }
}
