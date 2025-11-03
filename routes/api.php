<?php

use App\Http\Controllers\ArticleCategoriesController;
use App\Http\Controllers\PostTagController;
use App\Http\Controllers\ArticleTagController;
use App\Http\Controllers\NewsArticleController;
use App\Http\Controllers\PostCategoriesController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/', function () {
    return view('main_page');
});


Route::post('/postCategor', [PostCategoriesController::class, 'attach']);
Route::post('/categore', [ArticleCategoriesController::class, 'index']);
Route::post('/postTag', [PostTagController::class, 'attach']);
Route::post('/tag', [ArticleTagController::class, 'index']);
Route::post('/article', [NewsArticleController::class, 'index']);
Route::get('/user', [UserController::class, 'userList']);
Route::post('/user', [UserController::class, 'userСreate']);