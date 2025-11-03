@extends('components.layout')
@section('content')

<h1>Редактирование статьи: {{ $article->name }}</h1>

    {{-- Форма будет отправлять данные на маршрут 'articles.update' --}}
    <form method="POST" action="{{ route('articles.update', $article) }}">
        @csrf {{-- Обязательная защита от CSRF-атак --}}
        @method('PATCH') {{-- Говорим Laravel, что это на самом деле PATCH-запрос, а не POST --}}

        <div>
            <h4>Выберите теги:</h4>

            @foreach ($tags as $tag)
                <div>
                    <input
                        type="checkbox"
                        name="tags[]" {{-- Имя с [] означает, что в PHP придет массив --}}
                        value="{{ $tag->id }}"
                        id="tag-{{ $tag->id }}"
                        {{-- Это самая важная часть: проверяем, привязан ли уже этот тег к статье --}}
                        @if($article->tags->contains($tag)) checked @endif
                    >
                    <label for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                </div>
            @endforeach
        </div>

        <button type="submit">Сохранить теги</button>
    </form>

    {{-- Вывод сообщения об успехе, если оно есть --}}
    @if(session('success'))
        <div style="color: green; margin-top: 15px;">
            {{ session('success') }}
        </div>
    @endif

@endsection