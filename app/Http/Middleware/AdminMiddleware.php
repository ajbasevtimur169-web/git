<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Проверка, является ли пользователь администратором
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Если не админ — перенаправляем
        return redirect('/');
    }
}
