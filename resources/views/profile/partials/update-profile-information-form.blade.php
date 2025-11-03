<section>
    <!-- Заголовок секции (без изменений) -->
    <header>
        
    </header>

    <!-- Скрытая форма для верификации email (без изменений) -->
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <!-- ОСНОВНАЯ ФОРМА -->
    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="profile-header">
            <!-- Аватар -->
            @if (Auth::user()->avatar)
            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="User Avatar" class="profile-avatar">
            @else
            <!-- Заглушка, если аватара нет -->
            <div class="profile-avatar-placeholder">
                <span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
            </div>
            @endif

            <!-- Имя пользователя -->
            <h2 class="profile-name">{{ Auth::user()->name }}</h2>
        </div>


        <div class="profil-container">
            <div class="aside__content-enter-form profil">
                <h2>Изменить данные</h2>

                <div class="container">
                    <div class="profil-content">
                        <div>
                            <label for="avatar_upload" class="block mb-2 text-sm font-medium text-gray-900">Загрузить/изменить аватар</label>
                            <input id="avatar_upload" name="avatar" type="file" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">

                            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
                        </div>

                        <div>
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Изменить имя</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">

                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="profil-button">
                                {{ __('Сохранить') }}
                            </button>

                            @if (session('status') === 'profile-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="button__registr">{{ __('Сохранено') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>



    </form>
</section>