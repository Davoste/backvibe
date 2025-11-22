<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreatorPayout extends Model
{
    protected $fillable = [
        'creator_id',
        'tokens_withdrawn',
        'amount_paid',
        'method', // mpesa, bank, paypal, crypto
        'status' // pending, paid, failed
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
