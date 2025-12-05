<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Cases;
use App\Models\Client;
use App\Models\Judgment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display the Admin Dashboard with statistics and recent cases
     */
    public function dashboard()
    {
        $totalCases = Cases::count();
        $pendingCases = Cases::where('status', 'Pending')->count();
        $totalJudgments = Judgment::count();
        $totalUsers = Client::count();

        // Load latest 10 cases with relationship (optimized)
        $recentCases = Cases::where('status', 'Pending')->with('caseType')->take(10)->orderByDesc('filing_date')->get();

        return view('admin.dashboard', compact(
            'totalCases',
            'pendingCases',
            'totalJudgments',
            'totalUsers',
            'recentCases'
        ));
    }

    /**
     * Show the Add Admin Form
     */
    public function showAddAdminForm()
    {
        return view('admin.addAdmin');
    }

    /**
     * Store New Admin User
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

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Admin created successfully!');
    }
}
