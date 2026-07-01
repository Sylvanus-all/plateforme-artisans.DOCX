<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Produit;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
   public function index()
{
    $artisan = Auth::user()->artisan;
    
    if (!$artisan) {
        return redirect()->route('accueil')->with('error', 'Profil artisan introuvable.');
    }

    // ===== STATISTIQUES =====
    $totalProduits = Produit::where('artisan_id', $artisan->id)->count();
    $produitsEnAttente = Produit::where('artisan_id', $artisan->id)
        ->where('is_validated', false)
        ->where('is_rejected', false)
        ->count();
    
    $totalCommandes = Commande::where('artisan_id', $artisan->id)->count();
    $commandesEnAttente = Commande::where('artisan_id', $artisan->id)
        ->where('statut', 'en_attente')
        ->count();
    
    $chiffreAffaires = Commande::where('artisan_id', $artisan->id)
        ->where('statut', 'terminee')
        ->sum('montant_total');
    
    $messagesNonLus = Message::where('destinataire_id', Auth::id())
        ->whereNull('lu_a')
        ->count();

    // ===== COMMANDES RÉCENTES (TOUS LES STATUTS) =====
    $commandesRecentes = Commande::with(['client', 'produit'])
        ->where('artisan_id', $artisan->id)
        ->latest()
        ->take(10)
        ->get();

    // ===== PRODUITS RÉCENTS =====
    $produitsRecents = Produit::with('category')
        ->where('artisan_id', $artisan->id)
        ->latest()
        ->take(5)
        ->get();

    return view('artisan.dashboard', compact(
        'totalProduits',
        'produitsEnAttente',
        'totalCommandes',
        'commandesEnAttente',
        'chiffreAffaires',
        'messagesNonLus',
        'commandesRecentes',
        'produitsRecents'
    ));
}
}