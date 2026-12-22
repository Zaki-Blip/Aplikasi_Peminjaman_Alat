<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Terapkan locale Indonesia untuk seluruh halaman panel admin,
     * sehingga label bawaan Filament tampil dalam Bahasa Indonesia.
     */
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale('id');
        Carbon::setLocale('id');

        return $next($request);
    }
}
