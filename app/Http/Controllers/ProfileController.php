<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        // --- НАЧАЛО НАШЕГО НОВОГО КОДА ---

        // 1. Проверяем, был ли загружен файл с именем 'avatar'
        if ($request->hasFile('avatar')) {

            // 2. Если у пользователя уже есть старый аватар, удаляем его
            if ($request->user()->avatar) {
                Storage::disk('public')->delete($request->user()->avatar);
            }

            // 3. Сохраняем новый файл в папку 'storage/app/public/avatars'
            //    и записываем путь в переменную $path.
            //    ИМЕННО ЭТА СТРОКА, КОТОРУЮ ВЫ ИСКАЛИ
            $path = $request->file('avatar')->store('avatars', 'public');

            // 4. Присваиваем путь к новому аватару свойству 'avatar' модели User
            $request->user()->avatar = $path;
        }

        // --- КОНЕЦ НАШЕГО НОВОГО КОДА ---

        // Эта строка сохраняет ВСЕ изменения (имя, email и новый путь к аватару) в базу данных
        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
