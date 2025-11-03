@extends('components.layout')
@section('content')
<form method="POST" action="{{ route('register') }}">
    <aside class="aside__content">
        <!-- form -->
        <div class="aside__content-enter">
            <div class="content__h2 content__h2-enter">
                <h2>Зарегистрироваться</h2>
            </div>

            <div class="aside__content-enter-form">

                {{-- Выводим общие ошибки валидации сверху --}}
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('register') }}" class="aside__content-enter-form">
                    @csrf {{-- 1. ОБЯЗАТЕЛЬНАЯ ЗАЩИТА! --}}

                    <!-- Имя пользователя -->
                    <h3>Имя пользователя</h3>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />

                    <!-- E-mail -->
                    <h3>E-mail</h3>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />

                    <!-- Пароль -->
                    <h3>Пароль</h3>
                    <input type="password" id="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />

                    <!-- Подтверждение пароля -->
                    <h3>Подтвердите Пароль</h3>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />

                    <input type="submit" class="button__enter" value="Зарегистрироваться" />
                    <div class="button__registr">
                        <a href="{{ route('login') }}" class="button__registr">
                            Войти
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </aside>
</form>
@endsection