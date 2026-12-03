<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\DashboardController;


Route::get('/', [ItemController::class, 'home'])->name('home');
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/report/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/report', [ItemController::class, 'store'])->name('items.store');
    Route::get('/my-reports', [ItemController::class, 'mine'])->name('items.mine');
    Route::post('/items/{item}/claim', [ClaimController::class, 'store'])->name('claims.store');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/items/{item}/status', [DashboardController::class, 'updateItemStatus'])->name('items.status');
    Route::patch('/claims/{claim}', [DashboardController::class, 'updateClaim'])->name('claims.update');
});

Route::get('/', [ItemController::class, 'home'])->name('home');

Route::get('/items', [ItemController::class, 'index'])->name('items.index');

Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');

Route::middleware('auth')->group(function () {
    Route::get('/report', [ItemController::class, 'create'])->name('items.create');

    Route::post('/report', [ItemController::class, 'store'])->name('items.store');

    Route::get('/my-reports', [ItemController::class, 'mine'])->name('items.mine');
});
