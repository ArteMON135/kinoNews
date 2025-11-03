<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostCategoriesController;
use App\Http\Controllers\ArticleCategoriesController;
use App\Http\Controllers\ArticleTagController;
use App\Http\Controllers\NewsArticleController;
use App\Http\Controllers\PostTagController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminArticleController;
use App\Http\Middleware\IsAdmin;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->middleware('can:access-admin-panel')->group(function () {
    Route::resource('articles', AdminArticleController::class);
    Route::resource('tags', PostTagController::class)->only(['index', 'destroy']);
});

require __DIR__.'/auth.php';

Route::get('/', [NewsArticleController::class, 'showArticles'])->name('main_page');

Route::get('/categories/{category}', [NewsArticleController::class, 'showByCategory'])->name('categories.show');

Route::get('/news', function (){
    return view('news');
});

Route::post('/postCategor', [PostCategoriesController::class, 'attach']);
Route::post('/categore', [ArticleCategoriesController::class, 'index']);
Route::post('/postTag', [PostTagController::class, 'attach']);
Route::post('/tag', [ArticleTagController::class, 'index']);
Route::post('/article', [NewsArticleController::class, 'index']);
Route::get('/user', [UserController::class, 'userList']);
Route::post('/user', [UserController::class, 'userСreate']);

Route::get('/{article}', [NewsArticleController::class, 'show'])->name('articles.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('articles', AdminArticleController::class);
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(IsAdmin::class) // <-- ЗАЩИЩАЕМ ВСЮ ГРУППУ
    ->group(function () {
        Route::resource('articles', AdminArticleController::class);
        Route::resource('tags', PostTagController::class);
        // ... другие админские роуты ...
    });
