<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Cases;
use App\Models\Judgment;
use App\Models\User; // if you want total users
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Show admin dashboard with dynamic data
     */
    public function dashboard()
    {
        $totalCases = Cases::count();

        $pendingCases = Cases::where('status', 'Pending')->count();

        $totalJudgments = Judgment::count();

        $totalUsers = User::count();

        $recentCases = Cases::latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalCases',
            'pendingCases',
            'totalJudgments',
            'totalUsers',
            'recentCases'
        ));
    }

    /**
     * Show Add Admin form
     */
    public function showAddAdminForm()
    {
        return view('admin.addAdmin');
    }

    /**
     * Store new admin
     */
    public function storeAdmin(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6|confirmed',
        ]);

        Admin::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Admin created successfully!');
    }
}
