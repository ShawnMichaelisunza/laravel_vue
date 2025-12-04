<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/group-tab', function () {
    return Inertia::render('GroupTab/GroupTab');
})->middleware(['auth', 'verified'])->name('group.tab');


Route::controller(PostController::class)->group(function(){

    Route::get('posts/index', 'postIndex')->name('post.index');

    Route::get('posts/create', 'postCreate')->name('post.create');
    Route::post('posts/store', 'postStore')->name('post.store');

    Route::get('posts/edit/{id}', 'postEdit')->name('post.edit');
    Route::put('posts/update/{id}', 'postUpdate')->name('post.update');

    Route::delete('posts/delete/{id}', 'postDelete')->name('post.delete');
});



require __DIR__.'/auth.php';
