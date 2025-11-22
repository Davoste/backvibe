<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LockedPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'token_price',
        'lock_type', // 'pay_per_view' or 'subscription'
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function unlocks()
    {
        return $this->hasMany(PostUnlock::class);
    }
}
