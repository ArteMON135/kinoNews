<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Article_tag;
use Illuminate\Http\Request;
use App\Models\Article_categories;

class NewsArticleController extends Controller
{
    public function index(Request $request)
    {
        return Article::create($request->all());
        return Article::all();
    }

    public function edit(Article $article)
    {
        $allArticleTags = Article_tag::all();

        return view('articles.edit', [
            'article' => $article,
            'tags' => $allArticleTags
        ]);
    }

    public function update(Request $request, Article $article)
    {
        $article->tags()->sync($request->tags ?? []);

        return redirect()->route('articles.edit', $article)->with('success', 'Теги успешно обновлены!');
    }

    public function editCategories(Article $article)
    {
        $allCategories = Article_categories::all();

        // Загружать отношение больше не нужно, Eloquent сам все сделает.
        // Просто передаем данные в представление.

        return view('articles.editCategorie', [
            'article' => $article,
            'categories' => $allCategories
        ]);
    }

    /**
     * Обновляет категории для статьи.
     */
    public function updateCategories(Request $request, Article $article)
    {
            // 1. Валидация: убедимся, что пришел ID существующей категории,
        // или что поле пустое (если можно убрать категорию).
        $request->validate([
            'category_id' => 'nullable|exists:article_categories,id'
        ]);

        // 2. Просто обновляем одно поле в модели Article.
        $article->category_id = $request->category_id;
        $article->save();

        return redirect()->route('articles.editCategories', $article)
            ->with('success', 'Категория успешно обновлена!');
    }


    public function showArticles()
    {
        // Получаем все статьи из базы данных.
        // Сортируем их по дате создания, чтобы новые были сверху.
        // with('tags', 'categories') решает "проблему N+1 запроса",
        // подгружая связи сразу, а не для каждой статьи по отдельности.
        // paginate(10) - выводим по 10 статей на страницу.
        $articles = Article::with('tags', 'category')->latest()->paginate(10);

        $latestArticles = Article::latest()->take(5)->get();

        // Возвращаем view и передаем в него полученные статьи
        return view('main_page', [
            'articles' => $articles,
            'latestArticles' => $latestArticles
        ]);
    }

    public function showByCategory(Article_categories $category)
    {
        // Загружаем статьи, принадлежащие этой категории, с пагинацией
        $articles = $category->articles()->paginate(10);

        $latestArticles = Article::latest()->take(5)->get();

        // Передаем в представление и категорию, и статьи
        return view('newsCategoriesPage', [ // или в другой шаблон, например, articles.index
            'articles' => $articles,
            'currentCategory' => $category, // Передаем текущую категорию
            'latestArticles' => $latestArticles
        ]);
    }

    public function show(Article $article)
    {
        // Laravel уже нашел статью по ID из URL.
        // Отношения (теги, категории) будут подгружены "лениво" при обращении к ним в view.
        // Просто передаем найденную статью в представление.
        
        $article->load('category', 'tags');

        return view('newsPage', [
            'article' => $article
        ]);
    }
}
