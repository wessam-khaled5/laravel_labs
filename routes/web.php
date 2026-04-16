<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController; 
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Comment;


Route::resource('posts', PostController::class)->middleware('auth');


Route::resource('posts', PostController::class);

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
        ]);
        });
        
        Route::post('/comments', function(Request $request){
        
            Comment::create([
                'content' => $request->content,
                'post_id' => $request->post_id
            ]);
        
            return back();
        });


Route::get('/restore/{id}', function($id){
    \App\Models\Post::withTrashed()->find($id)->restore();
    return back();
});

Route::get('/dashboard', function () {
    return redirect('/posts');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('posts', PostController::class)->middleware('auth');

// زرار حذف نهائي
Route::get('/posts/{id}/force-delete', [PostController::class,'forceDelete'])
    ->name('posts.forceDelete')
    ->middleware('auth');

require __DIR__.'/auth.php';