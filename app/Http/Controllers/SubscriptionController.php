<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function subscribe(Request $request, $creatorId)
    {
        $validated = $request->validate([
            'price_monthly' => 'required|numeric'
        ]);

        $subscription = Subscription::create([
            'subscriber_id' => Auth::id(),
            'creator_id' => $creatorId,
            'price_monthly' => $validated['price_monthly'],
            'started_at' => now(),
            'expires_at' => now()->addMonth(),
            'is_active' => true
        ]);

        return response()->json($subscription, 201);
    }
}
