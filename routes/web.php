<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

// Public controllers
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;

// Admin controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProduitAdminController;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\TypeProduitController;
use App\Http\Controllers\Admin\IntelligenceController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Routes Web
|--------------------------------------------------------------------------
*/

// 🏠 Accueil & pages publiques
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/contact', 'contact')->name('contact');
Route::view('/about', 'about')->name('about');
Route::view('/mentions-legales', 'mentions-legales')->name('legal');
Route::view('/politique-confidentialite', 'politique-confidentialite')->name('privacy');

// 📦 Produits (public)
Route::get('/produits', [ProduitController::class, 'index'])->name('products.index');
Route::get('/produits/{id}', [ProduitController::class, 'show'])
    ->whereNumber('id')
    ->name('products.show');

// 🛒 PANIER
Route::get('/panier', [ProduitController::class, 'panier'])->name('panier');
Route::post('/panier/ajouter/{id}', [ProduitController::class, 'ajouterAuPanier'])->name('panier.ajouter');
Route::post('/panier/modifier/{id}', [ProduitController::class, 'updateQuantite'])->name('panier.modifier');
Route::post('/panier/supprimer/{id}', [ProduitController::class, 'supprimer'])->name('panier.supprimer');
Route::post('/panier/vider', [ProduitController::class, 'viderPanier'])->name('panier.vider');

// 💸 COUPON
Route::post('/appliquer-coupon', [ProduitController::class, 'appliquerCoupon'])->name('appliquer.coupon');

// 💳 CHECKOUT + PAIEMENT
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/checkout', [ProduitController::class, 'checkout'])->name('checkout');
    Route::post('/payer', [ProduitController::class, 'payer'])->name('payer');
});

// 👤 Redirection après connexion
Route::get('/redirect-user', function () {
    if (Auth::check() && (Auth::user()->is_admin ?? false)) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('dashboard');
})->name('redirect.user');

// 🧑‍💼 Espace utilisateur (non admin)
Route::middleware(['auth', 'redirect.admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// 📩 Formulaire contact (PUBLIC)
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// 🧠 Espace ADMIN
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/intelligence', [IntelligenceController::class, 'index'])->name('intelligence.index');
    Route::post('/intelligence/stock', [IntelligenceController::class, 'stock'])->middleware('throttle:10,1')->name('intelligence.stock');
    Route::post('/intelligence/sql', [IntelligenceController::class, 'sql'])->middleware('throttle:10,1')->name('intelligence.sql');

    // CRUD Produits, Catégories, Types
    Route::resource('produits', ProduitAdminController::class);
    Route::resource('categories', CategorieController::class)->except(['show'])->parameters(['categories' => 'categorie']);
    Route::resource('types', TypeProduitController::class);

    // Commandes
    Route::resource('commandes', AdminOrderController::class)->only(['index', 'show', 'update', 'destroy']);

    // Promotions & Coupons
    Route::resource('promotions', PromotionController::class);
    Route::resource('coupons', CouponController::class)->except(['show']);

    // Messages contact
    Route::resource('messages', AdminContactMessageController::class)->only(['index', 'show', 'destroy', 'update']);
});

// 👤 Profil utilisateur (protégé)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 🧩 Auth routes (Breeze)
require __DIR__ . '/auth.php';
