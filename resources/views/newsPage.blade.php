@extends('components.layout')
@section('content')
<!-- content -->
<aside class="content__str">
  <div class="content__news">
    <div class="content__h2 new__str">
      <h2>{{$article->name}}</h2>
    </div>

    <div class="content__news-div">
      <img src="{{asset('imges\logo\clock.svg')}}" alt="время" class="card_img article_card-img">
      <p>{{$article->created_at->format('d.m.Y')}}</p>
      <img src="{{asset('imges\logo\author.svg')}}" alt="автор" class="card_img article_card-img">
      <p>admin</p>

      @if ($article->category)
      {{-- И только если он существует, выводим его свойство name --}}
      <img src="{{asset('imges/logo/notebook.svg')}}" alt="время" class=" article_card-img">
      <p>{{ $article->category->name }}</p>
      @else

      @endif

    </div>

    <div class="content__news-div-div">
      <div class="content__news-div__content">
        <img src="{{ asset('storage/' . $article->cover) }}" alt="обложка" />
      </div>

      <div class="content__news-div-div__p">
        {!! ($article->text) !!}
      </div>

      @if($article->tags->isNotEmpty())
      <div class="content__news-div-div__teg">
        @foreach($article->tags as $tag)
        <a>{{ $tag->name }}</a>
        @endforeach
      </div>
      @endif

      <div class="content__news-div__st">
        <div class="content__news-div__st-a">
          <div class="content__news-div__st-a-div">
            <a href="#">
              <p>&laquo Предыдущая</p>
              <p class="mini">Предыдущая запись</p>
            </a>
          </div>
        </div>

        <div class="content__news-div__st-a">
          <div class="content__news-div__st-a-div">
            <a href="#">
              <p>Следующая &raquo</p>
              <p class="mini">Следующая запись</p>
            </a>
          </div>
        </div>
      </div>

      <div class="content__news-div__comment">
        <div class="content__news-div__comment-h2">
          <h2>Оставьте первый комментарий</h2>
        </div>

        <div class="content__news-div__comment__two-h2">
          <h2>Отправить ответ</h2>
          <p>Ваш e-mail не будет опубликован.</p>
          <p>Комментарий</p>
          <textarea name="" id=""></textarea>

          <div class="content__news-div__comment__two-h2__name">
            <p>Имя</p>
            <p class="p__name__glav">*</p>
          </div>
          <input type="text">

          <div class="content__news-div__comment__two-h2__name">
            <p>Email</p>
            <p class="p__name__glav">*</p>
          </div>
          <input type="text">
        </div>
        <button class="content__news-div__comment__two-h2-button__comment">Отправить комментарий</button>
      </div>
    </div>
  </div>

</aside>
<!-- content -->
@endsection