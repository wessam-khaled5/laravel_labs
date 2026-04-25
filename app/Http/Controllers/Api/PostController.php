<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;

class PostController extends Controller
{
    // 🔵 GET ALL POSTS
    public function index()
    {
        $posts = Post::with(['user','comments.user'])
            ->latest()
            ->paginate(5);

        return response()->json($posts);
    }

    // 🔵 GET SINGLE POST
    public function show($id)
    {
        $post = Post::with(['user','comments.user'])
            ->findOrFail($id);

        return response()->json($post);
    }

    // 🟢 CREATE POST
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|min:3',
            'description'=>'required|min:10'
        ]);

        $post = Post::create([
            'title'=>$request->title,
            'description'=>$request->description,
            'user_id'=>auth()->id()
        ]);

        return response()->json([
            'message'=>'Post created',
            'post'=>$post
        ],201);
    }

    // 🟡 UPDATE POST
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title'=>'required|min:3',
            'description'=>'required|min:10'
        ]);

        $post->update([
            'title'=>$request->title,
            'description'=>$request->description,
        ]);

        return response()->json([
            'message'=>'Post updated',
            'post'=>$post
        ]);
    }

    // 🔴 DELETE POST
    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        $post->delete();

        return response()->json([
            'message'=>'Deleted successfully'
        ]);
    }

    // 🟣 ADD COMMENT
    public function addComment(Request $request, $post_id)
    {
        $request->validate([
            'content'=>'required|min:2'
        ]);

        $comment = Comment::create([
            'content'=>$request->content,
            'user_id'=>auth()->id(),
            'post_id'=>$post_id
        ]);

        return response()->json([
            'message'=>'Comment added',
            'comment'=>$comment
        ],201);
    }

    // 🟣 GET COMMENTS FOR POST
    public function getComments($post_id)
    {
        $comments = Comment::with('user')
            ->where('post_id',$post_id)
            ->latest()
            ->get();

        return response()->json($comments);
    }
}