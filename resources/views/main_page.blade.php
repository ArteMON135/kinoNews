@extends('components.layout')
@section('content')


<!-- content -->

<div class="content">
  <!-- cards -->
  <div class="content__news">

    <!-- card -->
    @forelse ($articles as $article)
    <div class="content__news__one">
      <div class="img">
        <a href="{{ route('articles.show', $article) }}">
          <img src="{{ asset('storage/' . $article->cover) }}" alt="обложка" />
        </a>
      </div>

      <div class="content__text">
        <div class="content__text__h3">
          <h3><a href="{{ route('articles.show', $article) }}">{{$article->name}}</a></h3>
        </div>

        <div class="content__text__author">
          <div class="content__text__author time">
            <img src="{{asset('imges\logo\clock.svg')}}" alt="" class="card_img">
            <p>{{$article->created_at->format('d.m.Y')}}</p>
          </div>

          <div class="content__text__author name">
            <img src="{{asset('imges\logo\author.svg')}}" alt="" class="card_img">
            <p>{{$article->author}}</p>
          </div>

        </div>

        <div class="content__description">
          <p>
            {!! Str::words($article->text, 10, '...') !!}
          </p>
        </div>
      </div>
    </div>
    @empty
      <p>Новостей пока нет.</p>
    @endforelse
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
      <div class="last__posts_h1">
        <h2>Последнии записи</h2>
      </div>

      <div class="last__posts">
        <ul class="last__posts__ul">
          @forelse ($latestArticles as $latestArticle)
            <li><a href="{{ route('articles.show', $latestArticle) }}"># {{$latestArticle->name}}</a></li>
          @empty
            <li>Новостей пока нет.</li>
          @endforelse
        </ul>
      </div>
    </div>
    <!-- last_posts -->

  </aside>
  <!-- right_blog -->
</div>
<!-- content -->
@endsection