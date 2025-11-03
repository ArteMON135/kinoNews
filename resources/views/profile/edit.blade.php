@extends('components.layout')
@section('content')
<div class="content__str">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Мой профиль') }}
        </h2>
    </x-slot>



    <div>
        {{-- Заголовок страницы --}}
        <h1>Мой профиль</h1>

        {{-- ======================================================= --}}
        {{-- НАЧАЛО: Блок с условной ссылкой на админ-панель          --}}
        {{-- ======================================================= --}}
        @if (Auth::user() && Auth::user()->isAdmin())
        <div class="mb-8">
            <a href="{{ route('admin.articles.index') }}"
                class="inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition duration-300">
                Перейти в панель администратора
            </a>
        </div>
        @endif
        {{-- ======================================================= --}}
        {{-- КОНЕЦ: Блок с условной ссылкой на админ-панель           --}}
        {{-- ======================================================= --}}

        <div class="max-w-3xl mx-auto space-y-8">
            {{-- ... остальной код с include'ами форм ... --}}
        </div>
    </div>



    <div class="py-12">
        <div>
            <div>
                <div>
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="profil-container">
                <div>
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <form method="post" action="{{ route('profile.update') }}" class="profil-container" enctype="multipart/form-data">

                <div>
                    <div>
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection