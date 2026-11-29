
<?php

use App\Http\Controllers\AutomationCenterController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeaturesController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SimcardController;
use App\Http\Controllers\SimcardPackageController;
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
Route::view('/contact', 'contact')->name('contact');
Route::post('/contact', [ContactMessageController::class, 'storePublic'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::view('/billing', 'billing');
Route::get('/manage/login', [LoginController::class, 'index'])
    ->name('manage.login');
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->middleware('throttle:5,1')->name('login.store');
Route::get('/register', [LoginController::class, 'registerForm'])->name('register');
Route::post('/register', [LoginController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('profile')->middleware(['auth', 'active'])->group(function () {
    Route::get('/', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::get('/photo', [ProfilePhotoController::class, 'show'])->name('profile.photo');
    Route::post('/photo', [ProfilePhotoController::class, 'update'])->name('profile.photo.update');
    Route::delete('/photo', [ProfilePhotoController::class, 'destroy'])->name('profile.photo.destroy');
});

// ==================================
// RESOURCE ROUTES - MIDTERM PROJECT
// ==================================

Route::prefix('manage')->middleware(['auth', 'active', 'role:Admin,Employee'])->group(function () {

    Route::get('/', DashboardController::class)->name('manage.dashboard');
    Route::get('/automation', [AutomationCenterController::class, 'index'])
        ->middleware('role:Admin')
        ->name('manage.automation.index');
    Route::get('/profile/photo', [ProfilePhotoController::class, 'show'])
        ->name('manage.profile.photo');
    Route::post('/profile/photo', [ProfilePhotoController::class, 'update'])
        ->name('manage.profile.photo.update');
    Route::delete('/profile/photo', [ProfilePhotoController::class, 'destroy'])
        ->name('manage.profile.photo.destroy');
    Route::view('/admin', 'manage.admin-panel')
        ->middleware('role:Admin')
        ->name('manage.admin-panel');
    Route::get('/reports', [ReportsController::class, 'index'])
        ->name('manage.reports');
    Route::get('/reports/export/{format}', [ReportsController::class, 'export'])
        ->name('manage.reports.export')
        ->whereIn('format', ['csv', 'xlsx', 'pdf']);
    Route::resource('customers', CustomerController::class);

    Route::resource('simcards', SimcardController::class);
    Route::post('/simcards/{simcard}/packages', [SimcardPackageController::class, 'store'])
        ->middleware(['role:Admin', 'throttle:10,1'])
        ->name('simcards.packages.store');

    Route::resource('billing', BillingController::class);

    Route::resource('contact-messages', ContactMessageController::class);

    Route::resource('users', UserController::class)->middleware('role:Admin');

    Route::resource('features', FeaturesController::class);

    Route::resource('services', ServiceController::class);

});
