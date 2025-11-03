<section class="space-y-6">
    <div class="profil-container">
        <div class="aside__content-enter-form profil">
            <div class="container">
                <div class="profil-content">
                    <header>
                        <div class="content__h2">
                            <h2>
                                {{ __('Удалить учетную запись') }}
                            </h2>

                            <p>
                                {{ __('Как только ваша учетная запись будет удалена, все ее ресурсы и данные будут удалены безвозвратно. Перед удалением вашей учетной записи, пожалуйста, загрузите любые данные или информацию, которые вы хотите сохранить.') }}
                            </p>
                        </div>
                    </header>

                    <x-danger-button
                        x-data=""
                        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')" class="profil-button">{{ __('Удалить учетную запись') }}</x-danger-button>

                    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                            @csrf
                            @method('delete')

                            <div class="content__h2">
                                <h2 class="text-lg font-medium text-gray-900">
                                    {{ __('Вы уверены, что хотите удалить свою учетную запись?') }}
                                </h2>


                                <p class="mt-1 text-sm text-gray-600">
                                    {{ __('Как только ваша учетная запись будет удалена, все ее ресурсы и данные будут удалены безвозвратно. Пожалуйста, введите свой пароль, чтобы подтвердить, что вы хотите удалить свою учетную запись безвозвратно.') }}
                                </p>
                            </div>

                            <div class="mt-6">
                                <x-input-label for="password" value="{{ __('Пароль') }}" class="sr-only" />

                                <x-text-input
                                    id="password"
                                    name="password"
                                    type="password"
                                    class="mt-1 block w-3/4"
                                    placeholder="{{ __('Пароль') }}" />

                                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                            </div>

                            <div>
                                <x-secondary-button x-on:click="$dispatch('close')" class="profil-button">
                                    {{ __('Отменить') }}
                                </x-secondary-button>

                                <x-danger-button class="ms-3" class="profil-button">
                                    {{ __('Удалить учетную запись') }}
                                </x-danger-button>
                            </div>
                        </form>
                    </x-modal>
                </div>
            </div>
        </div>
    </div>

</section>