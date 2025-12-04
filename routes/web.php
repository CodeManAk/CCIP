<?php

use App\Http\Controllers\Admin\CaseController;
use App\Http\Controllers\Admin\CaseTypeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\CasePartyController;
use App\Http\Controllers\Admin\CourtController;
use App\Http\Controllers\HearingController;
use App\Http\Controllers\JudgementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\JudgeController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Public Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// Admin Login Routes
Route::get('/admin/login', [AdminLoginController::class, 'loginPage'])->name('loginPage');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');

/*
|--------------------------------------------------------------------------
| Admin Routes (Protected by 'admin.auth' middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['admin.auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Logout
    Route::get('logout', function () {
        session()->forget('admin_token');

        return redirect()->route('loginPage')->with('success', 'Logged out successfully');
    })->name('logout');

    // Admin Management
    Route::get('add', [AdminController::class, 'showAddAdminForm'])->name('add.form');
    Route::post('add', [AdminController::class, 'storeAdmin'])->name('add.store');

    // Case Management
    Route::get('cases/data', [CaseController::class, 'data'])
        ->name('cases.data');

    Route::resource('cases', CaseController::class);
    
    Route::get('case/view/{id}', [CaseController::class, 'viewCase'])
        ->name('case.view');


    // Parties for a case
    Route::get('case/{id}/party/create', [CasePartyController::class, 'create'])->name('party.create');
    Route::post('case/{id}/party/store', [CasePartyController::class, 'store'])->name('party.store');

    // Hearings for a case
    // Route::post('case/{id}/hearing/create', [HearingController::class, 'store'] )->name('hearing.create');
    Route::post('/hearing/old/{id}', [HearingController::class, 'storeOld'])
        ->name('hearing.old');

    Route::post('/hearing/new/{id}', [HearingController::class, 'storeNew'])
        ->name('hearing.new');

    // Judgments for a case
    Route::get('case/{id}/judgement/create', [JudgementController::class, 'create'])->name('case.judgement.create');

    // Case Types
    Route::resource('case-types', CaseTypeController::class);
    Route::get('/party', [CasePartyController::class, 'index'])->name('party.index');
    Route::get('/cases/party/{id}', [CasePartyController::class, 'show'])->name('party.show');
    
    Route::post('/hearing/{caseId}/store', [HearingController::class, 'store'])
        ->name('hearing.store');




    // Courts CRUD
    Route::resource('courts', CourtController::class);
    // Judges CRUD
    Route::resource('judges', JudgeController::class);
});

// Route::resource('case-types', CaseTypeController::class);