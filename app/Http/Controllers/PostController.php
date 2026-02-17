<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Create Post
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post = Post::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return response()->json([
            'message' => 'Post created successfully',
            'post' => $post,
        ], 201);
    }

    // Get All Posts (Logged-in user only)
    public function index(Request $request)
    {
        $posts = Post::where('user_id', $request->user()->id) ->with('comments')->get();
                     
            return response()->json([
            'posts' => $posts,
        ]);
    }

    // Get Single Post
    public function show(Request $request, $id)
    {
        $post = Post::where('id', $id)
                    ->where('user_id', $request->user()->id)
                    ->with('comments')
                    ->first();

        if (!$post) {
            return response()->json([
                'message' => 'Post not found',
            ], 404);
        }

        return response()->json([
            'post' => $post,
        ]);
    }

    // Update Post
    public function update(Request $request, $id)
    {
        $post = Post::where('id', $id)
                    ->where('user_id', $request->user()->id)
                    ->first();

        if (!$post) {
            return response()->json([
                'message' => 'Post not found',
            ], 404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return response()->json([
            'message' => 'Post updated successfully',
            'post' => $post,
        ]);
    }

    // Delete Post
    public function destroy(Request $request, $id)
    {
        $post = Post::where('id', $id)
                    ->where('user_id', $request->user()->id)
                    ->first();

        if (!$post) {
            return response()->json([
                'message' => 'Post not found',
            ], 404);
        }

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully',
        ]);
    }
}