<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TokenPackage;
use App\Models\TokenTransaction;
use Illuminate\Support\Facades\Auth;

class TokenController extends Controller
{
    public function buy(Request $request)
    {
        $validated = $request->validate([
            'package_id' => 'required|exists:token_packages,id'
        ]);

        $package = TokenPackage::findOrFail($validated['package_id']);

        $transaction = TokenTransaction::create([
            'user_id' => Auth::id(),
            'amount' => $package->tokens,
            'type' => 'purchase',
            'reference_id' => $package->id
        ]);

        $user = Auth::user();
        $user->token_balance += $package->tokens;
        $user->save();

        return response()->json(['transaction' => $transaction, 'new_balance' => $user->token_balance]);
    }

    public function transfer(Request $request)
    {
        $validated = $request->validate([
            'to_user_id' => 'required|exists:users,id',
            'amount' => 'required|integer|min:1'
        ]);

        $user = Auth::user();

        if($user->token_balance < $validated['amount']){
            return response()->json(['message' => 'Insufficient tokens'], 400);
        }

        $user->token_balance -= $validated['amount'];
        $user->save();

        $recipient = \App\Models\User::findOrFail($validated['to_user_id']);
        $recipient->token_balance += $validated['amount'];
        $recipient->save();

        TokenTransaction::create([
            'user_id' => $user->id,
            'amount' => $validated['amount'],
            'type' => 'transfer',
            'reference_id' => $recipient->id
        ]);

        return response()->json(['message' => 'Transfer successful']);
    }
}
