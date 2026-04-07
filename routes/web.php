<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

use Illuminate\Http\Request;
use App\Models\Comment;

Route::resource('posts', PostController::class);

Route::get('/restore/{id}', function($id){
    \App\Models\Post::withTrashed()->find($id)->restore();
    return back();
});


Route::post('/comments', function(Request $request){
    Comment::create([
        'content' => $request->content,
        'post_id' => $request->post_id
    ]);

    return back();
});