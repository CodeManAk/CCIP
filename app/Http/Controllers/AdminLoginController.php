<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AdminLoginController extends Controller
{
    public function loginPage()
    {
        if (session()->has('admin_token')) {
            return redirect('/admin/dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->with('error', 'Invalid login details!');
        }

        // Generate token
        $token = Str::random(60);

        // Store session
        session(['admin_token' => $token]);

        // Save token
        $admin->api_token = $token;
        $admin->save();

        return redirect('/admin/dashboard')->with('token', $token);
    }

    public function logout() {
    auth()->logout();
    return redirect('/'); 
}
}
