<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Models\Post;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    $posts = Post::with('user', 'comments.user')->latest()->get();
    return view('home.index', compact('posts'));
})->middleware(['auth', 'verified', 'role'])->name('home.index');



Route::get('/dashboard', function () {
    // if(! Gate::allows('access-admin')){
    //     abort(403, 'You are not allowed to access Dashboard.');
    // }
    $posts = Post::with('user', 'comments.user')->latest()->get();
    return view('dashboard', compact('posts'));
})->middleware(['auth', 'verified', 'role'])->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/post-store', [PostController::class, 'store'])->name('post.store');

Route::post('/comment-store/{post}', [CommentController::class, 'store'])->name('comment.store');

require __DIR__.'/auth.php';


