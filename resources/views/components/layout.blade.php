<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KinoNews.ru</title>
  <link
    rel="shortcut icon"
    href="{{asset('imges\logo\logo.png')}}"
    type="image/x-icon" />

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>
  <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

  <!-- container -->
  <div class="container">
    <!-- header -->
    <header class="header">
      <!-- logo -->
      <div class="header__content">
        <img src="{{asset('imges\logo\logo.png')}}" alt="логотип" class="logo" />
        <a href="/">
          <h1>KinoNews.ru</h1>
        </a>
      </div>
    </header>
    <!-- header -->

    <!-- nav -->
    <div class="navigation">
      <nav class="nav__mob">
        <div class="nav">
          <div class="nav__content">
            <ul>
              <li>
                <img src="#" alt="Menu" />
                <ul>
                  @foreach ($navCategories as $category)
                  <li>
                    {{--
                      Директива @class идеально подходит для условного добавления классов.
                      Она добавит класс 'active', если выражение request()->is(...) вернет true.
                      'categories/' . $category->id - проверяет, совпадает ли текущий URL
                      с шаблоном 'categories/1', 'categories/2' и т.д.
                    --}}
                    <a href="{{ route('categories.show', $category) }}"
                      @class(['activ'=> request()->is('categories/' . $category->id)])>
                      {{ $category->name }}
                    </a>
                  </li>
                  @endforeach
                </ul>
              </li>
            </ul>
          </div>
        </div>
      </nav>

      <nav class="nav__pc">
        <div class="nav">
          <div class="nav__content">
            <ul>
              {{-- Выводим категории из переменной, которую мы создали в AppServiceProvider --}}
              @foreach ($navCategories as $category)
              <li>
                {{--
                      Директива @class идеально подходит для условного добавления классов.
                      Она добавит класс 'active', если выражение request()->is(...) вернет true.
                      'categories/' . $category->id - проверяет, совпадает ли текущий URL
                      с шаблоном 'categories/1', 'categories/2' и т.д.
                    --}}
                <a href="{{ route('categories.show', $category) }}"
                  @class(['activ'=> request()->is('categories/' . $category->id)])>
                  {{ $category->name }}
                </a>
              </li>
              @endforeach

              <li>

                @auth
                  <li>
                    <a href="{{ route('profile.edit') }}">Профиль</a>
                  </li>

                  <li>
                    <form method="POST" action="{{ route('logout') }}">
                      @csrf
                      <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();"> Выйти </a>
                    </form>
                  </li>
                  @else
                  <li>
                    <a href="{{ route('login') }}" class="last">Войти</a>
                  </li>

                  <li>
                    <a href="{{ route('register') }}">Регистрация</a>
                  </li>
                @endauth
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </div>
    <!-- nav -->

    @yield('content')

    <!-- footer -->
    <footer class="footer">
      <p>Copyright © 2025 | oy my news <a href="/">KinoNews.ru</a></p>
    </footer>
    <!-- footer -->
  </div>
  <!-- container -->
</body>

</html>