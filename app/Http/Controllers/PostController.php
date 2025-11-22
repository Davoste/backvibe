<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\LockedPost;
use App\Models\PostUnlock;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    // List all posts or feed
    public function index()
    {
        $posts = Post::with('user')->latest()->get();
        return response()->json($posts);
    }

    // Create new post
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:image,video',
            'media_url' => 'required|string',
            'caption' => 'nullable|string',
            'is_locked' => 'boolean',
            'price_tokens' => 'nullable|integer'
        ]);

        $post = Post::create(array_merge($validated, ['user_id' => Auth::id()]));

        if(!empty($validated['is_locked']) && $validated['is_locked']){
            LockedPost::create([
                'post_id' => $post->id,
                'token_price' => $validated['price_tokens'] ?? 0
            ]);
        }

        return response()->json($post, 201);
    }

    // Unlock a post
    public function unlock($id)
    {
        $post = Post::findOrFail($id);

        // Example logic for unlocking
        $unlock = PostUnlock::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'tokens_spent' => $post->price_tokens ?? 0
        ]);

        return response()->json(['unlocked' => true, 'post' => $post]);
    }
}
