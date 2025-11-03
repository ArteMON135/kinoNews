@extends('components.layout')
@section('content')
    <aside class="aside__content">
        <!-- form -->
        <div class="aside__content-enter">
            <div class="content__h2 content__h2-enter">
                <h2>Войти</h2>
            </div>
            
            <!-- Session Status (например, после сброса пароля) -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="aside__content-enter-form">
                <form method="POST" action="{{ route('login') }}">
                    @csrf {{-- Обязательная защита! --}}

                    <!-- Email Address -->
                    <h3>E-mail</h3>
                    {{-- Breeze по умолчанию использует 'email' для входа, а не 'login' --}}
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />

                    <!-- Password -->
                    <h3>Пароль</h3>
                    <input type="password" id="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />

                    <br />
                    <input type="submit" class="button__enter" value="Войти" />
                    
                    {{-- Заменяем кнопку на обычную ссылку --}}
                    <a href="{{ route('register') }}" class="button__registr" >
                        Зарегистрироваться
                    </a>
                </form>
            </div>

            <div class="aside__content-enter-text">
                {{-- Проверяем, существует ли маршрут для сброса пароля --}}
                @if (Route::has('password.request'))
                    <p><a href="{{ route('password.request') }}">
                        {{ __('Забыли пароль?') }}
                    </a></p>
                @endif
            </div>
        </div>
    </aside>
@endsection
