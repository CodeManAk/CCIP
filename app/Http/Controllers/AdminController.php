<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
  
    public function dashboard()
    {
        // You can pass data to the dashboard view here if needed
        return view('admin.dashboard'); // Make sure this blade exists
    }
     // Show Add Admin form
    public function showAddAdminForm()
    {
        return view('admin.addAdmin');
    }

    // Store new admin
    public function storeAdmin(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Create admin
        Admin::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Admin created successfully!');
    }
}
