<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class PostCategoriesController extends Controller
{
    public function attach(Request $request)
    {
        // 1. Валидация: проверяем, что нам прислали ID
        // и что статья и тег с такими ID существуют в базе.
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'article_categories_id' => 'required|exists:article_categories,id',
        ]);

        // 2. Находим статью
        $article = Article::find($validated['article_id']);

        // 3. Используем наш метод отношения 'tags()' и привязываем тег
        $article->categories()->attach($validated['article_categories_id']);
    }
}
