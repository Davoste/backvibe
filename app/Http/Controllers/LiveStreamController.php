<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LiveStream;
use App\Models\TokenTransaction;
use Illuminate\Support\Facades\Auth;

class LiveStreamController extends Controller
{
    public function start(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255'
        ]);

        $stream = LiveStream::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'] ?? null,
            'stream_key' => bin2hex(random_bytes(16)),
            'is_live' => true,
            'started_at' => now()
        ]);

        return response()->json($stream, 201);
    }

    public function tip(Request $request, $id)
    {
        $validated = $request->validate([
            'tokens' => 'required|integer|min:1'
        ]);

        $stream = LiveStream::findOrFail($id);
        $user = Auth::user();

        if($user->token_balance < $validated['tokens']){
            return response()->json(['message' => 'Insufficient tokens'], 400);
        }

        $user->token_balance -= $validated['tokens'];
        $user->save();

        $creator = $stream->user;
        $creator->token_balance += $validated['tokens'];
        $creator->save();

        TokenTransaction::create([
            'user_id' => $user->id,
            'amount' => $validated['tokens'],
            'type' => 'tip',
            'reference_id' => $stream->id
        ]);

        return response()->json(['message' => 'Tip sent successfully']);
    }
}
