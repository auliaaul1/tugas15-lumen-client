<?php

namespace App\Http\Middleware;

use Closure;

class AuthSessionMiddleware
{
    public function handle($request, Closure $next)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['auth_token'])) {
            $_SESSION['flash_error'] = 'Silakan login terlebih dahulu.';
            return redirect('/login');
        }

        return $next($request);
    }
}
