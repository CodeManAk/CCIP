<?php

use App\Http\Controllers\Admin\CaseController;
use App\Http\Controllers\Admin\CaseTypeController;
use App\Http\Controllers\Admin\CourtController;
use App\Http\Controllers\Admin\JudgeController;
use App\Http\Controllers\Admin\JudgmentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\CasePartyController;
use App\Http\Controllers\Client\ClientCaseController;
use App\Http\Controllers\Client\clientCourtcontroller;
use App\Http\Controllers\Client\ClientDashboardController;
use App\Http\Controllers\Client\ClientLoginController;
use App\Http\Controllers\Client\ClientRegisterController;
use App\Http\Controllers\HearingController;
use App\Http\Controllers\JudgementController;
use Illuminate\Support\Facades\Route;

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
    Route::get('/get-judges/{courtId}', [JudgeController::class, 'getByCourt']);

    Route::resource('cases', CaseController::class);

    Route::get('case/view/{id}', [CaseController::class, 'viewCase'])
        ->name('case.view');

    //added by km
    Route::get('/cases/{id}', [CaseController::class, 'show'])->name('admin.cases.show');


    // // store Parties for a case

    // Add Party
    Route::post('case/{id}/party/store', [CasePartyController::class, 'store'])->name('party.store');
    // Update Party
    Route::post('party/{id}/update', [CaseController::class, 'updateParty'])
        ->name('admin.party.update');
    // Delete Party
    Route::delete('/cases/party/{party}', [CasePartyController::class, 'destroy'])
    ->name('cases.parties.destroy');

    // Fetch Party (AJAX for edit modal)
    Route::get('party/{id}/get', [CaseController::class, 'getParty'])
        ->name('admin.party.get');

    // hearing show and edit
    // hearing show and edit
    Route::get('hearing/index', [HearingController::class, 'index'])->name('hearing.index');
    Route::get('hearing/{id}/edit', [HearingController::class, 'edit'])->name('hearing.edit');
    Route::post('hearing/show', [HearingController::class, 'show'])->name('hearing.show');
    Route::put('/hearing/{id}', [HearingController::class, 'update'])->name('hearing.update');
    Route::post('hearing/description', [HearingController::class, 'getDescription'])->name('hearing.description');
    
    // Hearings for a case
    // Route::post('case/{id}/hearing/create', [HearingController::class, 'store'] )->name('hearing.create');
    Route::post('/hearing/old/{id}', [HearingController::class, 'storeOld'])
        ->name('hearing.old');

    Route::post('/hearing/new/{id}', [HearingController::class, 'storeNew'])
        ->name('hearing.new');

    // Judgments for a case
    // Route::get('case/{id}/judgement/create', [JudgementController::class, 'create'])->name('case.judgement.create');

    // Case Types
    // DataTables AJAX (custom)
    Route::post('case-types/data', [CaseTypeController::class, 'data'])
        ->name('case-types.data');

    // Resource routes (index, create, store, edit, update, delete)
    Route::resource('case-types', CaseTypeController::class)
        ->except(['show']); // optional: remove show if unused

    // Judgments
    // Route::get('/cases/{id}/judgment/add', [JudgmentController::class, 'create'])->name('judgment.add');
    // Route::post('/cases/{id}/judgment/store', [JudgmentController::class, 'store'])->name('judgment.store');
    // Route::delete('/judgment/{id}', [JudgmentController::class, 'destroy'])->name('judgment.delete');

    /*
    |--------------------------------------------------------------------------
    | Judgments (ADMIN – COMPLETE CRUD)
    |--------------------------------------------------------------------------
    */
    Route::get('judgments', [JudgmentController::class, 'index'])
        ->name('judgments.index');

    Route::get('cases/{case}/judgments/create', [JudgmentController::class, 'create'])
        ->name('judgments.create');

    Route::post('cases/{case}/judgments', [JudgmentController::class, 'store'])
        ->name('judgments.store');

    Route::get('judgments/{judgment}/edit', [JudgmentController::class, 'edit'])
        ->name('judgments.edit');

    Route::put('judgments/{judgment}', [JudgmentController::class, 'update'])
        ->name('judgments.update');

    Route::delete('judgments/{judgment}', [JudgmentController::class, 'destroy'])
        ->name('judgments.destroy');
        
    // Party Management
    Route::get('/parties', [CasePartyController::class, 'index'])->name('parties.index');
    Route::get('/parties/data', [CasePartyController::class, 'data'])->name('parties.data');
    Route::get('/parties/{id}', [CasePartyController::class, 'show'])->name('parties.show');

    Route::post('/hearing/{caseId}/store', [HearingController::class, 'store'])
        ->name('hearing.store');

    // Courts CRUD
    Route::resource('courts', CourtController::class);
    // Judges CRUD
    Route::resource('judges', JudgeController::class);

});

// Route::resource('case-types', CaseTypeController::class);

Route::prefix('client')->name('client.')->group(function () {

    // Public Routes
    Route::get('/login', [ClientLoginController::class, 'loginPage'])->name('login');
    Route::post('/login', [ClientLoginController::class, 'login'])->name('login.submit');

    // Registration Routes
    Route::get('/register', [ClientRegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [ClientRegisterController::class, 'register'])->name('register.submit');

    // Auth Protected Routes
    Route::middleware('client.auth')->group(function () {

        Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');
        Route::get('/logout', [ClientLoginController::class, 'logout'])->name('logout');

        Route::get('/cases', [ClientCaseController::class, 'index'])->name('cases.index');
        Route::get('/cases/{id}', [ClientCaseController::class, 'show'])->name('cases.show');

        // Court View Only
        Route::get('/courts', [ClientCourtController::class, 'index'])->name('courts.index');
        Route::get('/courts/{id}', [ClientCourtController::class, 'show'])->name('courts.show');

    });

});
