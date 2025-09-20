<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

use App\Models\Product;
use App\Models\Home;

// --- Frontend pages ---
Route::get('/', function() {
    $homes = Home::all();
    return view('index', compact('homes'));
});
Route::get('about', fn() => view('about'));
Route::get('products', function() {
    $products = Product::all();
    return view('products', compact('products'));
});
Route::get('contactus', fn() => view('contactus'));
Route::get('cart', fn() => view('cart'));
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// --- Admin pages ---
Route::get('/dashboard', [AdminController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth', 'verified','role:admin|manager')->group(function () {
    
    Route::get('/adminCategories', [CategoryController::class, 'index'])->name('admin.categories');
    Route::get('/adminProducts', [ProductController::class, 'index'])->name('admin.products');
    Route::get('/adminOrders', [OrderController::class, 'index'])->name('admin.orders');
    Route::get('/adminUsers', [UserController::class, 'index'])->name('admin.users')->middleware(['auth', 'verified','role:admin']); // Fixed: changed from customers to users
    Route::get('/adminSettings', [HomeController::class, 'index'])->name('admin.homes');
    Route::get('/adminRoles', [RoleController::class, 'index'])->name('admin.roles')->middleware(['auth', 'verified','role:admin']);
    Route::get('/adminPermissions', [PermissionController::class, 'index'])->name('admin.permissions');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified','role:admin|manager'])
    ->group(function () {
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('homes', HomeController::class);
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
        Route::resource('orders', OrderController::class);
    });


// --- User dashboard/profile ---
// Route::get('/dashboard', fn() => view('dashboard'))
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




    
// --- Auth routes (Breeze) ---
require __DIR__.'/auth.php';
