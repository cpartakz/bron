<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $roleName)
    {
        // Если пользователь не вошел — отказ
        if (!Auth::check()) {
            abort(403, 'У вас нет доступа.');
        }

        // Получаем имя роли текущего пользователя
        $userRole = Auth::user()->role->name;

        // Если роль не совпадает с требуемой И это не админ — отказ
        if ($userRole !== $roleName && $userRole !== 'admin') {
            abort(403, 'У вас нет доступа к этой странице.');
        }

        return $next($request);
    }
}