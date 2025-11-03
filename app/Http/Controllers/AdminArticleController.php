<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article_categories;
use App\Models\Article;
use App\Models\Article_tag;
use Illuminate\Support\Facades\Storage;

class AdminArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::latest()->paginate(15);
        return view('admin.articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $articles = Article::latest()->paginate(15); // Список для левой колонки
        $categories = Article_categories::all();     // Категории для формы
        $allTags = Article_tag::all();

        // Передаем флаг, что мы в режиме создания
        return view('admin.articles.index', [
            'articles' => $articles,
            'categories' => $categories,
            'isCreating' => true,
            'allTags' => $allTags,
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Валидация данных
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'text' => 'required|string',
            'category_id' => 'required|exists:article_categories,id',
            'cover' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048', // обложка обязательна, макс. 2МБ
            'author' => 'required|string|max:100',
            'tags' => 'nullable|array', // Поле tags необязательное и должно быть массивом
            'tags.*' => 'string|max:50', // Каждый элемент массива должен быть строкой
        ]);

        // 2. Загрузка файла
        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('covers', 'public');
            $validated['cover'] = $path;
        }

        // 3. Создание записи в БД
        $article = Article::create($validated);

        $this->syncTags($request, $article); // <--- ВЫЗЫВАЕМ НАШ НОВЫЙ МЕТОД

        return redirect()->route('admin.articles.index')->with('success', 'Статья успешно создана!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        $articles = Article::latest()->paginate(15); // Список для левой колонки
        $categories = Article_categories::all();     // Категории для формы
        $allTags = Article_tag::all();

        // Передаем статью для редактирования под другим именем, чтобы не было путаницы
        return view('admin.articles.index', [
            'articles' => $articles,
            'categories' => $categories,
            'articleToEdit' => $article,
            'allTags' => $allTags, // Передаем теги в представление
            'articleToEdit' => $article,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        // 1. Валидация
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'text' => 'required|string',
            'category_id' => 'required|exists:article_categories,id',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // обложка НЕ обязательна при обновлении
            'author' => 'required|string|max:100',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
        ]);

        // 2. Загрузка нового файла, если он есть
        if ($request->hasFile('cover')) {
            // Удаляем старый файл, чтобы не засорять хранилище
            if ($article->cover) {
                Storage::disk('public')->delete($article->cover);
            }
            $path = $request->file('cover')->store('covers', 'public');
            $validated['cover'] = $path;
        }

        // 3. Обновление записи
        $article->update($validated);

        $this->syncTags($request, $article); // <--- И ЗДЕСЬ ТОЖЕ

        return redirect()->route('admin.articles.index')->with('success', 'Статья успешно обновлена!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    private function syncTags(Request $request, Article $article)
    {
        $tagIds = [];
        $tagsFromRequest = $request->input('tags', []); // Получаем массив тегов

        foreach ($tagsFromRequest as $tagData) {
            if (is_numeric($tagData)) {
                // Если это число, значит это ID существующего тега
                $tagIds[] = (int) $tagData;
            } else {
                // Если это строка, значит это новый тег
                // firstOrCreate: найти тег с таким именем, или создать, если не найден
                $newTag = Article_tag::firstOrCreate(['name' => $tagData]);
                $tagIds[] = $newTag->id;
            }
        }

        // sync() - идеальный метод для сводных таблиц.
        // Он удалит старые связи, добавит новые и оставит существующие.
        $article->tags()->sync($tagIds);
    }
}
