<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pos\HistoryController;
use App\Http\Controllers\Pos\PosController;
use App\Http\Controllers\Pos\ReceiptController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return Auth::user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('pos.index');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::redirect('/', '/admin/dashboard');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');

    Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
    Route::get('/stocks/create', [StockController::class, 'create'])->name('stocks.create');
    Route::post('/stocks', [StockController::class, 'store'])->name('stocks.store');

    Route::post('/users/{user}/toggle', [UserController::class, 'toggleActive'])->name('users.toggle');
    Route::resource('users', UserController::class)->except(['show', 'destroy']);

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
});

Route::prefix('pos')->name('pos.')->middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/', [PosController::class, 'index'])->name('index');
    Route::get('/products/search', [PosController::class, 'search'])->name('products.search');

    Route::post('/cart', [PosController::class, 'addToCart'])->name('cart.add');
    Route::patch('/cart/{product}', [PosController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/{product}', [PosController::class, 'removeFromCart'])->name('cart.remove');
    Route::delete('/cart', [PosController::class, 'clearCart'])->name('cart.clear');

    Route::post('/checkout', [PosController::class, 'checkout'])->name('checkout');

    Route::get('/receipt/{invoiceNumber}', [ReceiptController::class, 'show'])->name('receipt');
    Route::get('/history', [HistoryController::class, 'index'])->name('history');
});
