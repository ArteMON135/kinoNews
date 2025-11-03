<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\Article_tag;
use Illuminate\Http\Request;

class ArticleTagController extends Controller
{
    public function index(Request $request)
    {
        // 1. Валидируем входящие данные
        $validatedData = $request->validate([
            'name' => 'required|string|unique:article_tags,name' // unique:tags,name - чтобы теги не повторялись
        ]);

        // 2. Добавляем slug в массив данных перед созданием
        $validatedData['slug'] = Str::slug($validatedData['name']);

        // 3. Создаем тег уже с полным набором данных (name + slug)
        // Замените 'Tag' на имя вашей модели, если оно другое (например, ArticleTag)
        $tag = Article_tag::create($validatedData);

        return response()->json($tag, 201);

        return Article_tag::create($request->all());
        return Article_tag::all();
    }
}
