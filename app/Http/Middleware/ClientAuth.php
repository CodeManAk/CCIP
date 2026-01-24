<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClientAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check login using session only
        if (!session()->has('client_id')) {
            return redirect()->route('client.login')->with('error', 'Please login first');
        }

        return $next($request);
    }
}


