@extends('components.layout')
@section('content')
<h1>Выбор категории для статьи: {{ $article->name }}</h1>

    <form method="POST" action="{{ route('articles.updateCategories', $article) }}">
        @csrf
        @method('PATCH')

        <div>
            <h4>Выберите категорию:</h4>
            
            <select name="category_id">
                {{-- Опция для сброса категории --}}
                <option value="">Без категории</option>
                
                @foreach ($categories as $category)
                    <option 
                        value="{{ $category->id }}"
                        {{-- Если ID текущей категории совпадает с ID категории статьи, делаем ее выбранной --}}
                        @if($article->article_category_id == $category->id) selected @endif
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit">Сохранить категорию</button>
    </form>

    {{-- ... --}}
    
@endsection