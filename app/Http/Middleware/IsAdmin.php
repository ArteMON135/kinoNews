<?php
// app/Http/Middleware/IsAdmin.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- 1. Импортируем фасад
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var \App\Models\User $user */ // <-- ВОТ ЭТА ВОЛШЕБНАЯ СТРОКА
        $user = Auth::user();

        if (!$user || !$user->isAdmin()) {
            abort(403, 'Доступ запрещен');
        }

        return $next($request);
    }
}
