<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        // Debug (remove later)
        // echo "<pre>";
        // print_r(session()->all());
        // echo "</pre>";

        if (!session()->has('admin_token')) {
            // return redirect('/admin/login');
            // echo "<script>alert('Please log in as admin to access this page.'); window.location.href = '/admin/login';</script>";
        }

        return $next($request);
    }
}
