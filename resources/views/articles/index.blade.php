@extends('components.layout')
@section('content')

    <h1>Список всех новостей</h1>

    <div class="articles-list">
        @forelse ($articles as $article)
            <div class="article-item" style="border-bottom: 1px solid #ccc; padding: 15px 0;">
                {{-- Ссылка на страницу конкретной статьи --}}
                <h2>
                    Название: {{ $article->name}}
                </h2>
                {{ $article->cover }}

                <img src="{{ asset('storage/' . $article->cover) }}" alt="">

                <p>Автор: {{ $article->author }}</p>

                {{-- Выводим теги статьи, если они есть --}}
                @if($article->tags->isNotEmpty())
                    <div>
                        <strong>Теги:</strong>
                        @foreach($article->tags as $tag)
                            <span style="background: #eee; padding: 2px 5px; border-radius: 3px;">
                                {{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <p>Новостей пока нет.</p>
        @endforelse
    </div>

    {{-- Ссылки для постраничной навигации --}}
    <div style="margin-top: 20px;">
        {{ $articles->links() }}
    </div>

@endsection