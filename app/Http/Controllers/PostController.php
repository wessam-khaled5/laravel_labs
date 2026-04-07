<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->withTrashed()->paginate(5);
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $users = User::all();
        return view('posts.create', compact('users'));
    }

    public function store(Request $request)
{
    $request->validate([
        'title'=>'required|min:3|unique:posts,title',
        'description'=>'required|min:10',
        'user_id'=>'required'
    ]);

    Post::create([
        'title' => $request->title,
        'description' => $request->description,
        'user_id' => $request->user_id
    ]);
     

    return redirect('/posts')->with('success','Added Successfully');
}

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $users = User::all();
        return view('posts.edit', compact('post','users'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title'=>'required|min:3|unique:posts,title,'.$post->id,
            'description'=>'required|min:10',
            'user_id'=>'required'
        ]);

        $post->update($request->all());

        return redirect('/posts');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return back();
    }

    
}