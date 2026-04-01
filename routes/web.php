<?php

use Illuminate\Support\Facades\Route;

$posts = [
    ['id' => 1, 'title' => 'Post 1', 'content' => 'Content 1'],
    ['id' => 2, 'title' => 'Post 2', 'content' => 'Content 2'],
     ['id' => 3, 'title' => 'Post 3', 'content' => 'Content 3'],
];

Route::get('/posts', function () use ($posts) {
    return view('posts.index', compact('posts'));
});

Route::get('/posts/create', function () {
    return view('posts.create');
});


// Route::get('/posts/{id}', function ($id){
//     $post=[
//         "id" => $id,
//         "title"=>"post1",
//         "content" => "Content"
        
//         ];
//         return view('posts.show', compact('post'));
//         })->where ('id' , '[0-9]+');
        
        
        Route::get('/posts/{id}', function ($id) use ($posts) {
            $post = collect($posts)->firstWhere('id', (int)$id);
            return view('posts.show', compact('post'));
        });