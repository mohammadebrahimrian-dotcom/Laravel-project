
<?php

use App\Http\Controllers\BillingController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeaturesController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SimcardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ==================================
// PUBLIC AWCC WEBSITE ROUTES
// ==================================

Route::view('/index', 'index');
Route::view('/', 'index');
Route::view('/features', 'features');
Route::get('/customers', [CustomerController::class, 'publicIndex']);
Route::view('/simcards', 'simcards');
Route::view('/contact', 'contact');
Route::view('/billing', 'billing');
Route::get('/manage/login', [LoginController::class, 'index'])
    ->name('manage.login');
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->middleware('throttle:5,1')->name('login.store');
Route::get('/register', [LoginController::class, 'registerForm'])->name('register');
Route::post('/register', [LoginController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ==================================
// RESOURCE ROUTES - MIDTERM PROJECT
// ==================================

Route::prefix('manage')->middleware(['auth', 'role:Admin,Employee'])->group(function () {

    Route::get('/', DashboardController::class)->name('manage.dashboard');
    Route::get('/reports/export/{format}', [DashboardController::class, 'export'])
        ->name('manage.reports.export')
        ->whereIn('format', ['csv', 'xlsx', 'pdf']);
    Route::resource('customers', CustomerController::class);

    Route::resource('simcards', SimcardController::class);

    Route::resource('billing', BillingController::class);

    Route::resource('contact-messages', ContactMessageController::class);

    Route::resource('users', UserController::class)->middleware('role:Admin');

    Route::resource('features', FeaturesController::class);

    Route::resource('services', ServiceController::class);

});
