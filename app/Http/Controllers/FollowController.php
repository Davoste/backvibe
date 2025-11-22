<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Follow;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function follow($id)
    {
        Follow::firstOrCreate([
            'follower_id' => Auth::id(),
            'following_id' => $id
        ]);

        return response()->json(['followed' => true]);
    }

    public function unfollow($id)
    {
        Follow::where([
            'follower_id' => Auth::id(),
            'following_id' => $id
        ])->delete();

        return response()->json(['unfollowed' => true]);
    }
}
