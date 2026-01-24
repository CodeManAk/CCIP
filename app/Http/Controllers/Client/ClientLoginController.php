<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;

class ClientLoginController extends Controller
{
    // Show login form
    public function loginPage()
    {
        return view('client.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $client = Client::where('email', $request->email)->first();

        if (!$client || !Hash::check($request->password, $client->password)) {
            return back()->with('error', 'Invalid credentials');
        }

        // Store session
        session([
            'client_id' => $client->id,
            'client_name' => $client->name
        ]);

        return redirect()->route('client.dashboard')->with('success', 'Login successful!');
    }

    // Logout
    public function logout()
    {
        session()->forget(['client_id', 'client_name']);
        session()->flush();

        return redirect()->route('public.index')->with('success', 'Logged out successfully');
    }
}

