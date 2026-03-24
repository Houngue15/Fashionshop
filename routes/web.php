<?php
// routes/web.php
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Shop\ShopController;
use Illuminate\Support\Facades\Route;

// ════════════════════════════════════════════════════════════
// BOUTIQUE (public)
// ════════════════════════════════════════════════════════════
Route::get('/',                              [ShopController::class, 'home'])->name('shop.home');
Route::get('/boutique',                      [ShopController::class, 'index'])->name('shop.index');
Route::get('/boutique/{slug}',               [ShopController::class, 'product'])->name('shop.product');
Route::get('/categorie/{slug}',              [ShopController::class, 'category'])->name('shop.category');

// Panier
Route::get('/panier',                        [ShopController::class, 'cart'])->name('shop.cart');
Route::post('/panier/{id}',                  [ShopController::class, 'addToCart'])->name('shop.cart.add');
Route::patch('/panier/{id}',                 [ShopController::class, 'updateCart'])->name('shop.cart.update');
Route::delete('/panier/{id}',                [ShopController::class, 'removeFromCart'])->name('shop.cart.remove');

// Checkout & confirmation
Route::get('/commander',                     [ShopController::class, 'checkout'])->name('shop.checkout');
Route::post('/commander',                    [ShopController::class, 'placeOrder'])->name('shop.order.place');
Route::get('/confirmation/{number}',         [ShopController::class, 'orderConfirmation'])->name('shop.order.confirmation');

// ════════════════════════════════════════════════════════════
// AUTHENTIFICATION (inclus directement — PAS de require auth.php)
// ════════════════════════════════════════════════════════════
Route::middleware('guest')->group(function () {
    Route::get('/connexion',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion',    [AuthController::class, 'login']);
    Route::get('/inscription',   [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription',  [AuthController::class, 'register']);
});
Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ════════════════════════════════════════════════════════════
// ADMINISTRATION (protégé auth + admin)
// ════════════════════════════════════════════════════════════
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/',         [DashboardController::class, 'index'])->name('dashboard');

    // Produits
    Route::get('/produits',                  [ProductController::class, 'index'])->name('products.index');
    Route::get('/produits/creer',            [ProductController::class, 'create'])->name('products.create');
    Route::post('/produits',                 [ProductController::class, 'store'])->name('products.store');
    Route::get('/produits/{product}/editer', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/produits/{product}',        [ProductController::class, 'update'])->name('products.update');
    Route::delete('/produits/{product}',     [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/produits/attributs',        [ProductController::class, 'attributes'])->name('products.attributes');
});

// Ajout dynamique — à intégrer dans le groupe admin existant ci-dessus si vous refactorisez
// Pour l'instant on les déclare ici séparément avec le même middleware
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Commandes
    Route::get('/commandes',                     [OrderController::class, 'index'])->name('orders.index');
    Route::get('/commandes/{order}',             [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/commandes/{order}/statut',    [OrderController::class, 'updateStatus'])->name('orders.status');

    // Clients
    Route::get('/clients',                       [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/clients/{user}',                [CustomerController::class, 'show'])->name('customers.show');
});
