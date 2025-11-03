@extends('components.layout')
@section('content')
<aside class="aside__content">
    <div class="aside__content-enter">
        <div class="content__h2 content__h2-enter">
            <h2>Сброс пароля</h2>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="aside__content-enter-form">
            <h3>{{ __('Забыли пароль? Нет проблем. Просто сообщите нам свой адрес электронной почты, и мы отправим вам ссылку для сброса пароля, с помощью которой вы сможете выбрать новый пароль.') }}</h3>
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('E-mail')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button class="button__enter">
                    {{ __('Сброса пароля') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</aside>
@endsection