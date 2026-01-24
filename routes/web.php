<?php

use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\Admin\CaseController;
use App\Http\Controllers\Admin\CaseTypeController;
use App\Http\Controllers\Admin\CourtController;
use App\Http\Controllers\Admin\JudgeController;
use App\Http\Controllers\Admin\JudgmentController;
use App\Http\Controllers\Admin\AdminMessageController;

// Client Controllers
use App\Http\Controllers\Client\ClientDashboardController;
use App\Http\Controllers\Client\ClientLoginController;
use App\Http\Controllers\Client\ClientRegisterController;
use App\Http\Controllers\Client\ClientCaseController;
use App\Http\Controllers\Client\ClientCourtController;
use App\Http\Controllers\Client\ClientAccountController;
use App\Http\Controllers\ClientMessageController;

// Other Controllers
use App\Http\Controllers\CasePartyController;
use App\Http\Controllers\HearingController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Main Home Page (Public View)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Public Controller routes
use App\Http\Controllers\PublicController;

Route::get('/public', [PublicController::class, 'index'])->name('public.index');
Route::get('/search', [PublicController::class, 'search'])->name('public.search');
Route::get('/cases/{id}', [PublicController::class, 'caseShow'])->name('public.case');
Route::get('/judgments', [PublicController::class, 'judgments'])->name('public.judgments');
Route::get('/judgments/{id}/download', [PublicController::class, 'judgmentDownload'])->name('public.judgment.download');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// Admin Auth (Guest)
Route::get('/admin/login', [AdminLoginController::class, 'loginPage'])->name('loginPage');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');

// Admin Protected Routes
Route::middleware(['admin.auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard & Logout
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('logout', function () {
        session()->forget('admin_token');
        return redirect()->route('public.index')->with('success', 'Logged out successfully');
    })->name('logout');

    // Admin Management
    Route::get('add', [AdminController::class, 'showAddAdminForm'])->name('add.form');
    Route::post('add', [AdminController::class, 'storeAdmin'])->name('add.store');

    // --- Case Management ---
    Route::get('cases/data', [CaseController::class, 'data'])->name('cases.data');
    Route::resource('cases', CaseController::class);
    Route::get('case/view/{id}', [CaseController::class, 'viewCase'])->name('case.view');
    // Common Judge fetching for cases
    Route::get('/get-judges/{courtId}', [JudgeController::class, 'getByCourt']);

    // --- Party Management ---
    Route::get('/parties', [CasePartyController::class, 'index'])->name('parties.index');
    Route::get('/parties/data', [CasePartyController::class, 'data'])->name('parties.data');
    Route::get('/parties/{id}', [CasePartyController::class, 'show'])->name('parties.show');
    Route::post('case/{id}/party/store', [CasePartyController::class, 'store'])->name('party.store');
    Route::post('party/{id}/update', [CaseController::class, 'updateParty'])->name('party.update');
    Route::get('party/{id}/get', [CaseController::class, 'getParty'])->name('party.get');
    Route::delete('/cases/party/{party}', [CasePartyController::class, 'destroy'])->name('parties.destroy');

    // --- Hearing Management ---
    Route::get('hearing/index', [HearingController::class, 'index'])->name('hearing.index');
    Route::get('hearing/{id}/edit', [HearingController::class, 'edit'])->name('hearing.edit');
    Route::post('hearing/show', [HearingController::class, 'show'])->name('hearing.show');
    Route::put('/hearing/{id}', [HearingController::class, 'update'])->name('hearing.update');
    Route::post('hearing/description', [HearingController::class, 'getDescription'])->name('hearing.description');
    Route::post('/hearing/old/{id}', [HearingController::class, 'storeOld'])->name('hearing.old');
    Route::post('/hearing/new/{id}', [HearingController::class, 'storeNew'])->name('hearing.new');
    Route::post('/hearing/{caseId}/store', [HearingController::class, 'store'])->name('hearing.store');

    // --- Case Types ---
    Route::post('case-types/data', [CaseTypeController::class, 'data'])->name('case-types.data');
    Route::resource('case-types', CaseTypeController::class)->except(['show']);

    // Case Types
    // DataTables AJAX (custom)
    Route::post('case-types/data', [CaseTypeController::class, 'data'])
        ->name('case-types.data');

    // Resource routes (index, create, store, edit, update, delete)
    Route::resource('case-types', CaseTypeController::class)
        ->except(['show']); // optional: remove show if unused




    /*
    |--------------------------------------------------------------------------
    | Judgments (ADMIN – COMPLETE CRUD)
    |--------------------------------------------------------------------------
    */
    Route::get('/judgment', [JudgmentController::class, 'index'])
        ->name('judgment.index');

    Route::get('/case/{id}/judgment/create', [JudgmentController::class, 'create'])
        ->name('case.judgment.create');

    Route::post('/case/{id}/judgment', [JudgmentController::class, 'store'])
        ->name('case.judgment.store');

    Route::get('judgment/{judgment}/edit', [JudgmentController::class, 'edit'])
        ->name('judgment.edit');

    Route::put('/judgment/{judgment}', [JudgmentController::class, 'update'])
        ->name('judgment.update');

    Route::delete('/judgment/{judgment}', [JudgmentController::class, 'destroy'])
        ->name('judgment.destroy');




    // Party Management
    Route::get('/parties', [CasePartyController::class, 'index'])->name('parties.index');
    Route::get('/parties/data', [CasePartyController::class, 'data'])->name('parties.data');
    Route::get('/parties/{id}', [CasePartyController::class, 'show'])->name('parties.show');

    Route::post('/hearing/{caseId}/store', [HearingController::class, 'store'])
        ->name('hearing.store');

    // Courts CRUD
    // --- Judgments (Full CRUD) ---
    Route::resource('judgments', JudgmentController::class);
    Route::get('judgments/{judgment}/download', [JudgmentController::class, 'download'])->name('judgments.download');

    // --- Courts & Judges ---
    Route::resource('courts', CourtController::class);
    Route::resource('judges', JudgeController::class);

    // --- Admin Inbox (New Feature) ---
    Route::get('/inbox', [AdminMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{id}', [AdminMessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{id}/reply', [AdminMessageController::class, 'reply'])->name('messages.reply');
    Route::delete('/messages/{id}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');
});

/*
|--------------------------------------------------------------------------
| Client Routes
|--------------------------------------------------------------------------
*/

Route::prefix('client')->name('client.')->group(function () {

    // Auth (Guest)
    Route::get('/login', [ClientLoginController::class, 'loginPage'])->name('login');
    Route::post('/login', [ClientLoginController::class, 'login'])->name('login.submit');
    Route::get('/register', [ClientRegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [ClientRegisterController::class, 'register'])->name('register.submit');

    // Auth Protected Routes
    Route::middleware('client.auth')->group(function () {
        Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');
        Route::get('/logout', [ClientLoginController::class, 'logout'])->name('logout');

        // Client Case Views
        Route::get('/cases', [ClientCaseController::class, 'index'])->name('cases.index');
        Route::get('/cases/{id}', [ClientCaseController::class, 'show'])->name('cases.show');

        // Client Court Views
        Route::get('/courts', [ClientCourtController::class, 'index'])->name('courts.index');
        Route::get('/courts/{id}', [ClientCourtController::class, 'show'])->name('courts.show');

        // Messaging (New Feature)
        Route::post('/send-message', [ClientMessageController::class, 'store'])->name('messages.store');
        Route::get('/messages', [ClientMessageController::class, 'index'])->name('messages.index');

        // Account Management
        Route::get('/account', [ClientAccountController::class, 'show'])->name('account');
        Route::post('/account/update', [ClientAccountController::class, 'updateProfile'])->name('account.update');
        Route::post('/account/password', [ClientAccountController::class, 'updatePassword'])->name('account.password');
    });
});