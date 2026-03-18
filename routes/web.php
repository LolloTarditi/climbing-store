<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AIAssistantController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\AdminReturnsController;

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');

// Resi (Admin)
Route::prefix('returns')->group(function () {
    Route::get('/', [AdminReturnsController::class, 'index'])->name('admin.returns.index');
    Route::get('/{id}', [AdminReturnsController::class, 'show'])->whereNumber('id')->name('admin.returns.show');
    Route::post('/{id}/approve', [AdminReturnsController::class, 'approve'])->whereNumber('id')->name('admin.returns.approve');
    Route::post('/{id}/reject', [AdminReturnsController::class, 'reject'])->whereNumber('id')->name('admin.returns.reject');
    Route::post('/{id}/complete', [AdminReturnsController::class, 'complete'])->whereNumber('id')->name('admin.returns.complete');
});

// Resi (solo utenti autenticati)
Route::middleware(['auth'])->prefix('returns')->group(function () {
    Route::get('/my-orders', [ReturnController::class, 'myOrders'])->name('returns.my-orders');
    Route::get('/create/{orderId}', [ReturnController::class, 'create'])->name('returns.create');
    Route::post('/store/{orderId}', [ReturnController::class, 'store'])->name('returns.store');
    Route::get('/show/{id}', [ReturnController::class, 'show'])->name('returns.show');
});

// AI Assistant
Route::post('/ai/chat', [AIAssistantController::class, 'chat'])->name('ai.chat');
Route::get('/ai/test', [AIAssistantController::class, 'index'])->name('ai.test');
// AI Assistant
Route::post('/ai/chat', [AIAssistantController::class, 'chat'])->name('ai.chat');
Route::post('/ai/clear', [AIAssistantController::class, 'clearConversation'])->name('ai.clear');
Route::get('/ai/test', [AIAssistantController::class, 'index'])->name('ai.test');

// ============================================
// ROUTE PUBBLICHE (accessibili a tutti)
// ============================================

Route::get('/', [HomeController::class, 'index'])->name('Myindex');
Route::get('/Catalog', [CatalogController::class, 'catalog'])->name('MyCatalog');
Route::get('/ProductDetail/{id}', [CatalogController::class, 'detailProduct'])->name('MyProductDetail');
Route::get('/About', [AboutController::class, 'index'])->name('MyAbout');

// Carrello
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');

// ============================================
// AUTENTICAZIONE (Laravel UI genera automaticamente)
// ============================================
Auth::routes();

// Profilo Utente
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
});

// ============================================
// ROUTE ADMIN (solo per amministratori loggati)
// ============================================

Route::middleware(['admin'])->prefix('admin')->group(function () {
    
    // Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('admin.home');
    
    // Prodotti
    Route::get('/products', [AdminController::class, 'productList'])->name('MyAdminProducts');
    Route::get('/products/create', [AdminController::class, 'create'])->name('admin.products.create');
    Route::post('/products/store', [AdminController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [AdminController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{id}', [AdminController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminController::class, 'destroy'])->name('admin.products.destroy');
    
    // Statistiche
    Route::get('/stats', [StatsController::class, 'index'])->name('admin.stats');
    
    // Clienti
    Route::get('/customers', [CustomersController::class, 'index'])->name('admin.customers');
    Route::get('/customers/{id}', [CustomersController::class, 'show'])->name('admin.customers.show');
});

// Admin - Statistiche
Route::get('/admin/stats', [StatsController::class, 'index'])->name('admin.stats');

// Admin - Clienti
Route::get('/admin/customers', [CustomersController::class, 'index'])->name('admin.customers');
Route::get('/admin/customers/{id}', [CustomersController::class, 'show'])->name('admin.customers.show');

// Carrello
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');

// Route Home
Route::get('/', 'App\Http\Controllers\HomeController@index')->name('Myindex');
Route::get('/About', 'App\Http\Controllers\AboutController@about')->name('MyAbout');
Route::get('/Catalog', 'App\Http\Controllers\CatalogController@catalog')->name('MyCatalog');
Route::get('/ProductDetail/{id}', 'App\Http\Controllers\CatalogController@detailProduct')->name('MyProductDetail');

// Route Admin - Home
Route::get('/admin', [AdminController::class, 'index'])->name('admin.home');

// Route Admin - Products
Route::get('/admin/products', [AdminController::class, 'productList'])->name('MyAdminProducts');
Route::get('/admin/products/create', [AdminController::class, 'create'])->name('admin.products.create');
Route::post('/admin/products/store', [AdminController::class, 'store'])->name('admin.products.store');
Route::get('/admin/products/{id}/edit', [AdminController::class, 'edit'])->name('admin.products.edit');
Route::put('/admin/products/{id}', [AdminController::class, 'update'])->name('admin.products.update');
Route::delete('/admin/products/{id}', [AdminController::class, 'destroy'])->name('admin.products.destroy');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
