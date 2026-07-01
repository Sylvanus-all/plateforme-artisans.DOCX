<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Artisan\DashboardController as ArtisanDashboard;
use App\Http\Controllers\Artisan\ProduitController;
use App\Http\Controllers\Client\DashboardController as ClientDashboard;
use App\Http\Controllers\Investisseur\DashboardController as InvestisseurDashboard;
use App\Http\Controllers\CatalogueController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

use App\Http\Controllers\ContactController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\PaymentController;


// ===== PAGE D'ACCUEIL PUBLIQUE =====
Route::get('/', [AccueilController::class, 'accueil'])->name('accueil');

// ===== CATALOGUE PUBLIC =====
Route::get('/catalogue', [CatalogueController::class, 'index'])->name('catalogue');
Route::get('/produit/{produit}', [CatalogueController::class, 'show'])->name('produit.show');
// ===== AUTHENTIFICATION =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ===== PAGES LÉGALES =====
Route::get('/conditions', function () {
    return view('pages.conditions');
})->name('conditions');

Route::get('/confidentialite', function () {
    return view('pages.confidentialite');
})->name('confidentialite');
// ===== PAGE CONTACT =====
Route::get('/contact', [App\Http\Controllers\ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [App\Http\Controllers\ContactController::class, 'send'])->name('contact.send');

// ===== MOT DE PASSE OUBLIÉ =====
Route::get('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ===== REDIRECTION PAR DÉFAUT =====
Route::get('/dashboard', function () {
    $user = auth()->user();
    return redirect()->route(match($user->role) {
        'artisan' => 'artisan.dashboard',
        'investisseur' => 'investisseur.dashboard',
        default => 'client.dashboard',
    });
})->middleware('auth')->name('dashboard');

// ===== ESPACE ARTISAN =====
Route::middleware(['auth', 'role:artisan'])->prefix('artisan')->name('artisan.')->group(function () {
    Route::get('/dashboard', [ArtisanDashboard::class, 'index'])->name('dashboard');
    Route::resource('produits', ProduitController::class);
    Route::get('/commandes', [\App\Http\Controllers\CommandeController::class, 'commandesRecues'])->name('commandes.index');
    Route::post('/commandes/{commande}/statut', [\App\Http\Controllers\CommandeController::class, 'updateStatut'])->name('commandes.updateStatut');
});

// ===== ESPACE CLIENT =====
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', [ClientDashboard::class, 'index'])->name('dashboard');
    Route::get('/profil', [App\Http\Controllers\Client\ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [App\Http\Controllers\Client\ProfilController::class, 'update'])->name('profil.update');
    Route::get('/favoris', [App\Http\Controllers\Client\FavorisController::class, 'index'])->name('favoris.index');
    Route::post('/favoris/{produit}', [App\Http\Controllers\Client\FavorisController::class, 'toggle'])->name('favoris.toggle');

});
 
Route::middleware(['auth'])->group(function () {
    Route::get('/commander/{produit}', [CommandeController::class, 'create'])->name('commande.create');
    Route::post('/commander/{produit}', [CommandeController::class, 'store'])->name('commande.store');
    Route::get('/mes-commandes', [CommandeController::class, 'mesCommandes'])->name('client.commandes.index');
});

/// ===== INVESTISSEUR =====
Route::middleware(['auth', 'role:investisseur'])->prefix('investisseur')->name('investisseur.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Investisseur\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/entreprise', [App\Http\Controllers\Investisseur\DashboardController::class, 'entreprise'])->name('entreprise');
    Route::put('/entreprise', [App\Http\Controllers\Investisseur\DashboardController::class, 'entrepriseUpdate'])->name('entreprise.update');
    Route::get('/opportunites', [App\Http\Controllers\Investisseur\DashboardController::class, 'opportunites'])->name('opportunites');
});

// ===== ADMIN =====
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Validation des produits
    Route::get('/produits/validation', [App\Http\Controllers\Admin\ProduitController::class, 'index'])->name('produits.index');
    Route::post('/produits/{produit}/valider', [App\Http\Controllers\Admin\ProduitController::class, 'valider'])->name('produits.valider');
    Route::post('/produits/{produit}/rejeter', [App\Http\Controllers\Admin\ProduitController::class, 'rejeter'])->name('produits.rejeter');
    Route::delete('/produits/{produit}', [App\Http\Controllers\Admin\ProduitValidationController::class, 'destroy'])->name('produits.destroy');
});
// ===== ESPACE ARTISAN =====
Route::middleware(['auth', 'role:artisan'])->prefix('artisan')->name('artisan.')->group(function () {
    Route::get('/dashboard', [ArtisanDashboard::class, 'index'])->name('dashboard');
    Route::resource('produits', ProduitController::class);
    Route::get('/profile', [App\Http\Controllers\Artisan\ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profile', [App\Http\Controllers\Artisan\ProfileController::class, 'update'])->name('profil.update');
    
    
    // ✅ AJOUTER CES ROUTES POUR LE PROFIL
    Route::get('/profil', [\App\Http\Controllers\Artisan\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profil/edit', [\App\Http\Controllers\Artisan\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [\App\Http\Controllers\Artisan\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil/portfolio/{index}', [\App\Http\Controllers\Artisan\ProfileController::class, 'deletePortfolioImage'])->name('profile.deleteImage');
});

// ===== MESSAGERIE =====
Route::middleware(['auth'])->group(function () {
    Route::get('/messages', [\App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{partnerId}', [\App\Http\Controllers\MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{partnerId}', [\App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');
    Route::get('/contacter/{produit}', [\App\Http\Controllers\MessageController::class, 'createFromProduit'])->name('messages.createFromProduit');
});

// ===== FAVORIS =====
Route::middleware(['auth'])->group(function () {
    Route::post('/favoris/{produit}', [\App\Http\Controllers\FavoriController::class, 'toggle'])->name('favoris.toggle');
});

// ===== ÉVALUATIONS =====
    Route::middleware(['auth'])->group(function () {
    Route::get('/evaluations/commande/{commande}', [\App\Http\Controllers\EvaluationController::class, 'create'])->name('evaluations.create');
    Route::post('/evaluations/commande/{commande}', [\App\Http\Controllers\EvaluationController::class, 'store'])->name('evaluations.store');
    Route::get('/artisans/{artisan}/evaluations', [\App\Http\Controllers\EvaluationController::class, 'index'])->name('evaluations.index');
});

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);


// Route pour envoyer le client vers le guichet FedaPay
Route::get('/payment/initiate/{commande}', [PaymentController::class, 'initiatePayment'])->name('payment.initiate');

// Route de retour automatique après la saisie du code PIN
Route::get('/payment/callback', [PaymentController::class, 'paymentCallback'])->name('payment.callback');



Route::post('/notifications/mark-as-read', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return response()->json(['success' => true]);
})->middleware('auth')->name('notifications.read');
