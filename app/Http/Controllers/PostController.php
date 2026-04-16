<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\File;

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
            'title'=>'required|min:3',
            'description'=>'required|min:10',
            'user_id'=>'required',
            'image'=>'required|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        Post::create([
            'title'=>$request->title,
            'description'=>$request->description,
            'user_id'=>$request->user_id,
            'image'=>$imageName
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
        'title'=>'required|min:3',
        'description'=>'required|min:10',
        'user_id'=>'required',
        'image'=>'nullable|image|mimes:jpg,png,jpeg|max:2048'
    ]);

    if($request->hasFile('image')){

        if($post->image && File::exists(public_path('images/'.$post->image))){
            File::delete(public_path('images/'.$post->image));
        }

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        // 🔥 الحل هنا
        $post->image = $imageName;
    }

    $post->update([
        'title'=>$request->title,
        'description'=>$request->description,
        'user_id'=>$request->user_id,
        'image'=>$post->image // 🔥 مهم جدًا
    ]);

    return redirect('/posts');
}

    public function destroy(Post $post)
    {
        if($post->image && File::exists(public_path('images/'.$post->image))){
         
        }

        $post->delete();

        return back();
    }

    public function forceDelete($id)
{
    $post = Post::withTrashed()->findOrFail($id);

    if($post->image && File::exists(public_path('images/'.$post->image))){
        File::delete(public_path('images/'.$post->image));
    }

    $post->forceDelete();

    return back()->with('success','Deleted Permanently');
}
}