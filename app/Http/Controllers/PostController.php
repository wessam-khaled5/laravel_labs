<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    private $posts = [
        ["id"=>1,"title"=>"Post 1","content"=>"Content 1"],
        ["id"=>2,"title"=>"Post 2","content"=>"Content 2"],
        ["id"=>3,"title"=>"Post 3","content"=>"Content 3"],
    ];

    public function index()
    {
        return view('posts.index', ['posts'=>$this->posts]);
    }
    
    public function create()
    {
        return view('posts.create');
    }
   
    public function store(Request $request)
    {
        return redirect('/posts');
    }

    public function show($id)
    {
        $post = collect($this->posts)->firstWhere('id', (int)$id);
        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = collect($this->posts)->firstWhere('id', (int)$id);
        return view('posts.edit', compact('post'));
    }

    
    public function update(Request $request, $id)
    {
        return redirect('/posts');
    }
  
    public function destroy($id)
    {
        return redirect('/posts');
    }
}