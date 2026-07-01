<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Artisan;
use App\Models\Produit;
use App\Models\Commande;
use App\Models\Evaluation;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== STATISTIQUES GLOBALES =====
        $totalUsers = User::count();
        $totalArtisans = Artisan::count();
        $totalProduits = Produit::count();
        $totalCommandes = Commande::count();
        $produitsEnAttente = Produit::where('is_validated', false)->count();
        $chiffreAffairesTotal = Commande::where('statut', 'terminee')->sum('montant_total');

        // ===== PRODUITS EN ATTENTE DE VALIDATION (10 derniers) =====
        $produitsEnAttenteListe = Produit::with(['artisan.user', 'category'])
            ->where('is_validated', false)
            ->latest()
            ->take(10)
            ->get();

        // ===== UTILISATEURS RÉCENTS (5 derniers) =====
        $usersRecents = User::latest()->take(5)->get();

        // ===== COMMANDES RÉCENTES (5 dernières) =====
        $commandesRecentes = Commande::with(['client', 'artisan.user', 'produit'])
            ->latest()
            ->take(5)
            ->get();

        // ===== STATISTIQUES PAR MOIS (6 derniers mois) =====
        $commandesParMois = Commande::select(
                DB::raw('MONTH(created_at) as mois'),
                DB::raw('YEAR(created_at) as annee'),
                DB::raw('COUNT(*) as nombre'),
                DB::raw('SUM(montant_total) as montant')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('mois', 'annee')
            ->orderBy('annee', 'asc')
            ->orderBy('mois', 'asc')
            ->get();

        // ===== RÉPARTITION PAR CATÉGORIE =====
        $produitsParCategorie = Produit::join('categories', 'produits.category_id', '=', 'categories.id')
            ->select('categories.nom', DB::raw('COUNT(produits.id) as total'))
            ->groupBy('categories.id', 'categories.nom')
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalArtisans',
            'totalProduits',
            'totalCommandes',
            'produitsEnAttente',
            'chiffreAffairesTotal',
            'produitsEnAttenteListe',
            'usersRecents',
            'commandesRecentes',
            'commandesParMois',
            'produitsParCategorie'
        ));
    }
}