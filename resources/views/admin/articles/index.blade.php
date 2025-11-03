@extends('components.layout')
@section('content')

<!-- content -->

<div class="content">
    <!-- cards -->
    <div class="content__news">
        <div class="content__h2">
            <h2>Все статьи</h2>
            <div class="last__posts__ul">
                <a class="new_article" href="{{ route('admin.articles.create') }}" style="display: block; margin-bottom: 15px;">+ Создать новую статью</a>
            </div>
        </div>
        <!-- card -->
        @foreach($articles as $item)
        <div class="content__news__one">
            <div class="img">
                <a href="{{ route('admin.articles.edit', $item) }}">
                    <img src="{{ asset('storage/' . $item->cover) }}" alt="обложка" />
                </a>
            </div>

            <div class="content__text">
                <div class="content__text__h3">
                    <h3><a href="{{ route('admin.articles.edit', $item) }}">{{ $item->name }}</a></h3>
                </div>

                <div class="content__text__author">
                    <div class="content__text__author time">
                        <img src="{{asset('imges\logo\clock.svg')}}" alt="" class="card_img">
                        <p>{{$item->created_at->format('d.m.Y')}}</p>
                    </div>

                    <div class="content__text__author name">
                        <img src="{{asset('imges\logo\author.svg')}}" alt="" class="card_img">
                        <p>{{$item->author}}</p>
                    </div>
                </div>

                <div class="content__description">
                    <p>
                        {!! Str::words($item->text, 10, '...') !!}
                    </p>
                </div>
            </div>
        </div>
        @endforeach
        <!-- card -->

        <div style="margin-top: 20px;" class="next_page">
            {{ $articles->links('pagination::default') }}
        </div>

    </div>
    <!-- cards -->

    <!-- right_blog -->
    <aside class="content__right__blog">
        <!-- last_posts -->
        <div class="last__posts__blog">

            @if(isset($isCreating))
            {{-- Если мы на странице /create --}}
            <h3>Создание новой статьи</h3>
            @include('admin.articles._form', ['categories' => $categories])

            @elseif(isset($articleToEdit))
            {{-- Если мы на странице /edit/{id} --}}
            <h3>Редактирование: {{ $articleToEdit->name }}</h3>
            @include('admin.articles._form', ['article' => $articleToEdit, 'categories' => $categories])

            @else
            {{-- Если мы на главной странице админки /admin/articles --}}
            <div style="padding: 20px; background-color: #f8f9fa; border-radius: 5px; text-align: center; height: 100%;" class="last__posts__ul">
                <p>← Выберите статью из списка для редактирования</p>
                <p>или</p>
                <p><a href="{{ route('admin.articles.create') }}" class="new_article">Создайте новую статью</a></p>
            </div>
            @endif

        </div>
        <!-- last_posts -->

    </aside>
    <!-- right_blog -->
</div>
<!-- content -->


<!-- старый код -->


@endsection