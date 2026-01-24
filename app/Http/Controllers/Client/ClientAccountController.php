<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientAccountController extends Controller
{
    public function show()
    {
        $client = Auth::user();
        return view('client.account', compact('client'));
    }

    public function updateProfile(Request $request)
    {
        $client = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $client->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $client->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone ?? $client->phone,
        ]);

        return redirect()->route('client.account')->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $client = Auth::user();

        if (!Hash::check($request->current_password, $client->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $client->update(['password' => Hash::make($request->password)]);

        return redirect()->route('client.account')->with('success', 'Password changed successfully!');
    }
}
