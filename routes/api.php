<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\Api\PostController;

//////////////////////////////////////
// 🔐 Login (Token)
//////////////////////////////////////

Route::post('/login', function(Request $request){

    $request->validate([
        'email'=>'required|email',
        'password'=>'required'
    ]);

    $user = User::where('email',$request->email)->first();

    if(!$user || !Hash::check($request->password,$user->password)){
        return response()->json(['message'=>'Invalid credentials'],401);
    }

    return response()->json([
        'token'=>$user->createToken('api-token')->plainTextToken
    ]);
});

//////////////////////////////////////
// 🔒 Protected Routes
//////////////////////////////////////

Route::middleware('auth:sanctum')->group(function () {

    // posts
    Route::get('/posts', [PostController::class,'index']);
    Route::get('/posts/{id}', [PostController::class,'show']);
    Route::post('/posts', [PostController::class,'store']);
    Route::put('/posts/{id}', [PostController::class,'update']);
    Route::delete('/posts/{id}', [PostController::class,'destroy']);

    // 🔥 comments
    Route::post('/posts/{id}/comments', [PostController::class,'addComment']);
    Route::get('/posts/{id}/comments', [PostController::class,'getComments']);
});