<?php

namespace App\Http\Controllers;

use App\Models\Article_tag;
use App\Models\Article;
use Illuminate\Http\Request;

class PostTagController extends Controller
{
    public function attach(Request $request)
    {
        // 1. Валидация: проверяем, что нам прислали ID
        // и что статья и тег с такими ID существуют в базе.
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'article_tag_id' => 'required|exists:article_tags,id',
        ]);

        // 2. Находим статью
        $article = Article::find($validated['article_id']);

        // 3. Используем наш метод отношения 'tags()' и привязываем тег
        $article->tags()->attach($validated['article_tag_id']);
    }
}
