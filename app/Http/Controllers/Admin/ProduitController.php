<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    // Liste de tous les produits avec filtres
    public function index(Request $request)
    {
        $filter = $request->input('filter', 'en_attente');
        
        $query = Produit::with(['artisan.user', 'category']);
        
        switch ($filter) {
            case 'valides':
                $query->where('is_validated', true);
                break;
            case 'rejetes':
                $query->where('is_rejected', true);
                break;
            case 'en_attente':
            default:
                $query->where('is_validated', false)->where('is_rejected', false);
                break;
        }
        
        $produits = $query->latest()->paginate(15);
        
        // Compteurs
        $enAttente = Produit::where('is_validated', false)->where('is_rejected', false)->count();
        $valides = Produit::where('is_validated', true)->count();
        $rejetes = Produit::where('is_rejected', true)->count();
        
        return view('admin.produits.index', compact('produits', 'filter', 'enAttente', 'valides', 'rejetes'));
    }

    // Valider un produit
    public function valider(Produit $produit)
    {
        $produit->update([
            'is_validated' => true,
            'is_rejected' => false,
            'is_published' => true,
        ]);

        return back()->with('success', '✅ Produit "' . $produit->nom . '" validé et publié !');
    }

    // Rejeter un produit
    public function rejeter(Request $request, Produit $produit)
    {
        $produit->update([
            'is_validated' => false,
            'is_rejected' => true,
            'is_published' => false,
        ]);

        return back()->with('success', '❌ Produit "' . $produit->nom . '" rejeté.');
    }

    // Supprimer un produit
    public function destroy(Produit $produit)
    {
        if ($produit->images) {
            foreach ($produit->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $nom = $produit->nom;
        $produit->delete();

        return back()->with('success', '🗑️ Produit "' . $nom . '" supprimé définitivement.');
    }
}