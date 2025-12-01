<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminLoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CaseController;

// //Admin login Routes
// Route::get('/admin/login', [AdminLoginController::class, 'loginPage']);
// Route::post('/admin/login', [AdminLoginController::class, 'login']);

// //dashboard route
// // Route::get('/admin/dashboard', function () {
// //     return "Welcome Admin! Token: " . session('token');
// // });
// // Route::get('/admin/dashboard', function () {
// //     return view('admin.dashboard');
// // });
// Route::middleware(['admin.auth'])->group(function () {
//     Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
// });

// logout admin route
Route::get('/admin/logout', function () {
    session()->forget('admin_token');

    return redirect()->route('loginPage')->with('success', 'Logged out successfully');
})->name('admin.logout');

// Public Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// Admin Login Routes
Route::get('/admin/login', [AdminLoginController::class, 'loginPage'])->name('loginPage');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');

// 
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');



// Show Add Admin Form
Route::get('/admin/add', [AdminController::class, 'showAddAdminForm'])->name('admin.add.form');

// Handle Add Admin Form Submission
Route::post('/admin/add', [AdminController::class, 'storeAdmin'])->name('admin.add.store');

Route::get('/temp/index', function () {
    return view('temp.index');
});

//case controller routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('cases', CaseController::class);
});

/* routes
| HTTP Verb | URI                    | Action  | Route Name          |
| --------- | ---------------------- | ------- | ------------------- |
| GET       | /admin/cases           | index   | admin.cases.index   |
| GET       | /admin/cases/create    | create  | admin.cases.create  |
| POST      | /admin/cases           | store   | admin.cases.store   |
| GET       | /admin/cases/{id}      | show    | admin.cases.show    |
| GET       | /admin/cases/{id}/edit | edit    | admin.cases.edit    |
| PUT/PATCH | /admin/cases/{id}      | update  | admin.cases.update  |
| DELETE    | /admin/cases/{id}      | destroy | admin.cases.destroy |

*/