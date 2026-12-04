<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BirthdayGuest
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        if (!session('birthday_guest')) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}