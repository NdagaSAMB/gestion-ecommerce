<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\StockController;

// 1. Accueil : On redirige la racine vers le login sans lui donner le nom 'login'
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. Authentification (Login)
Route::get('/login', function() {
        return view('auth.login-color');
    })->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 3. Inscription (Register)
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// 4. Dashboard (Une seule route suffit)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// 5. Routes pour les produits
Route::middleware('auth')->group(function () {
    // Route produits avec les couleurs de login
    Route::get('/products', function() {
        $products = App\Models\Product::with('category')->orderBy('created_at', 'desc')->paginate(10);
        $categories = App\Models\Category::where('is_active', true)->orderBy('name')->get();
        return view('products.index-global', compact('products', 'categories'));
    })->name('products.index');
    
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::patch('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggleStatus');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('products/{product}/stock-adjustment', [ProductController::class, 'stockAdjustment'])->name('products.stock-adjustment');
    Route::post('products/{product}/stock-adjustment', [ProductController::class, 'stockAdjustment']);
    Route::get('products/low-stock', [ProductController::class, 'lowStock'])->name('products.low-stock');
});

// 6. Routes pour les catégories
Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class);
});

// 7. Routes pour les clients
Route::middleware('auth')->group(function () {
    Route::resource('customers', CustomerController::class);
    Route::get('customers/{customer}/orders', [CustomerController::class, 'orders'])->name('customers.orders');
    Route::get('customers/{customer}/invoices', [CustomerController::class, 'invoices'])->name('customers.invoices');
});

// 8. Routes pour les commandes
Route::middleware('auth')->group(function () {
    Route::resource('orders', OrderController::class);
    Route::post('orders/{order}/create-invoice', [OrderController::class, 'createInvoice'])->name('orders.create-invoice');
    Route::post('orders/{order}/add-payment', [OrderController::class, 'addPayment'])->name('orders.add-payment');
});

// 9. Routes pour les factures
Route::middleware('auth')->group(function () {
    Route::resource('invoices', InvoiceController::class);
    Route::post('invoices/{invoice}/add-payment', [InvoiceController::class, 'addPayment'])->name('invoices.add-payment');
    Route::get('invoices/{invoice}/download', [InvoiceController::class, 'download'])->name('invoices.download');
});

// 10. Routes pour la gestion des stocks
Route::middleware('auth')->group(function () {
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('/stock/movements', [StockController::class, 'movements'])->name('stock.movements');
    Route::get('/stock/low-stock', [StockController::class, 'lowStock'])->name('stock.low-stock');
    Route::post('/stock/adjustment', [StockController::class, 'adjustment'])->name('stock.adjustment');
    Route::get('/stock/bulk-adjustment', [StockController::class, 'bulkAdjustment'])->name('stock.bulk-adjustment');
    Route::post('/stock/bulk-adjustment', [StockController::class, 'storeBulkAdjustment'])->name('stock.store-bulk-adjustment');
    Route::get('/stock/report', [StockController::class, 'report'])->name('stock.report');
    Route::get('/stock/export', [StockController::class, 'export'])->name('stock.export');
});

// 11. Routes statiques temporaires (à remplacer par les vraies vues)
Route::get('/orders-temp', function () {
    return view('orders');
})->middleware('auth')->name('orders-temp');

Route::get('/clients-temp', function () {
    return view('clients');
})->middleware('auth')->name('clients-temp');

// Routes SHEIN Style
Route::get('/dashboard-shein', function() {
    return view('dashboard-shein');
})->name('dashboard.shein');

Route::get('/products-shein', function() {
    $products = App\Models\Product::with('category')->orderBy('created_at', 'desc')->paginate(10);
    $categories = App\Models\Category::where('is_active', true)->orderBy('name')->get();
    return view('products.index-shein', compact('products', 'categories'));
})->name('products.shein.index');

Route::get('/login-shein', function() {
    return view('auth.login-shein');
})->name('login-shein');

// Routes Simplifiées (2 couleurs, boutons corrigés)
Route::get('/dashboard-simple', function() {
    return view('dashboard-simple');
})->name('dashboard.simple');

Route::get('/products-simple', function() {
    $products = App\Models\Product::with('category')->orderBy('created_at', 'desc')->paginate(10);
    $categories = App\Models\Category::where('is_active', true)->orderBy('name')->get();
    return view('products.index-fixed', compact('products', 'categories'));
})->name('products.simple.index');

Route::get('/login-simple', function() {
    return view('auth.login-simple');
})->name('login-simple');

// Route pour la page de login avec nouvelles couleurs
Route::get('/login-color', function() {
    return view('auth.login-color');
})->name('login-color');

// Routes Globales avec les couleurs de login
Route::get('/dashboard-global', function() {
    return view('dashboard-global');
})->name('dashboard.global');

Route::get('/products-global', function() {
    $products = App\Models\Product::with('category')->orderBy('created_at', 'desc')->paginate(10);
    $categories = App\Models\Category::where('is_active', true)->orderBy('name')->get();
    return view('products.index-global', compact('products', 'categories'));
})->name('products.global.index');

// Routes des catégories
require __DIR__.'/categories.php';

// Include test routes
require __DIR__.'/test-categories.php';

// Include order routes
require __DIR__.'/orders.php';

// Include customer routes
require __DIR__.'/customers.php';
