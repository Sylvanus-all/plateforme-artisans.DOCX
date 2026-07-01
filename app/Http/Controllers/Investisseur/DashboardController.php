<?php

namespace App\Http\Controllers\Investisseur;

use App\Http\Controllers\Controller;
use App\Models\Artisan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // ===== DASHBOARD PRINCIPAL =====
    public function index()
    {
        $user = Auth::user();
        
        // Récupérer le profil investisseur
        $profilInvestisseur = DB::table('investisseurs')
            ->where('user_id', $user->id)
            ->first();

        // Si le profil n'existe pas, on le crée
        if (!$profilInvestisseur) {
            $profilId = DB::table('investisseurs')->insertGetId([
                'user_id' => $user->id,
                'entreprise' => 'Mon Entreprise',
                'type_investissement' => 'Non défini',
                'budget_min' => 0,
                'budget_max' => 0,
                'description' => null,
                'is_approved' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $profilInvestisseur = DB::table('investisseurs')->find($profilId);
        }

        // ===== STATISTIQUES =====
        $totalOpportunites = DB::table('opportunites')
            ->where('investisseur_id', $profilInvestisseur->id)
            ->count();
            
        $opportunitesEnAttente = DB::table('opportunites')
            ->where('investisseur_id', $profilInvestisseur->id)
            ->where('statut', 'en_attente')
            ->count();
            
        $opportunitesAcceptees = DB::table('opportunites')
            ->where('investisseur_id', $profilInvestisseur->id)
            ->where('statut', 'acceptee')
            ->count();
        
        $montantTotalPropose = DB::table('opportunites')
            ->where('investisseur_id', $profilInvestisseur->id)
            ->sum('montant_propose');

        // ===== ARTISANS DISPONIBLES =====
        $artisansDisponibles = Artisan::with('user')
            ->whereHas('produits', function($q) {
                $q->where('is_validated', true);
            })
            ->whereNotIn('id', function($query) use ($profilInvestisseur) {
                $query->select('artisan_id')
                    ->from('opportunites')
                    ->where('investisseur_id', $profilInvestisseur->id);
            })
            ->take(4)
            ->get();

        // ===== MES PROPOSITIONS RÉCENTES =====
        $mesOpportunites = DB::table('opportunites')
            ->join('artisans', 'opportunites.artisan_id', '=', 'artisans.id')
            ->join('users', 'artisans.user_id', '=', 'users.id')
            ->where('opportunites.investisseur_id', $profilInvestisseur->id)
            ->select('opportunites.*', 'users.name as artisan_name', 'artisans.specialite')
            ->orderBy('opportunites.created_at', 'desc')
            ->take(5)
            ->get();

        return view('investisseur.dashboard', compact(
            'profilInvestisseur',
            'totalOpportunites',
            'opportunitesEnAttente',
            'opportunitesAcceptees',
            'montantTotalPropose',
            'artisansDisponibles',
            'mesOpportunites'
        ));
    }

    // ===== PAGE MON ENTREPRISE =====
    public function entreprise()
    {
        $user = Auth::user();
        $profil = DB::table('investisseurs')->where('user_id', $user->id)->first();

        if (!$profil) {
            $id = DB::table('investisseurs')->insertGetId([
                'user_id' => $user->id,
                'entreprise' => '',
                'type_investissement' => '',
                'budget_min' => 0,
                'budget_max' => 0,
                'description' => '',
                'is_approved' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $profil = DB::table('investisseurs')->find($id);
        }

        return view('investisseur.entreprise', compact('profil'));
    }

    public function entrepriseUpdate(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'entreprise' => 'required|string|max:255',
            'type_investissement' => 'required|string|max:255',
            'budget_min' => 'nullable|numeric|min:0',
            'budget_max' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        DB::table('investisseurs')
            ->where('user_id', $user->id)
            ->update([
                'entreprise' => $request->entreprise,
                'type_investissement' => $request->type_investissement,
                'budget_min' => $request->budget_min ?? 0,
                'budget_max' => $request->budget_max ?? 0,
                'description' => $request->description,
                'updated_at' => now(),
            ]);

        return back()->with('success', '✅ Profil entreprise mis à jour avec succès !');
    }

    // ===== PAGE MES OPPORTUNITÉS =====
    public function opportunites()
    {
        $user = Auth::user();
        $profil = DB::table('investisseurs')->where('user_id', $user->id)->first();

        if (!$profil) {
            return redirect()->route('investisseur.dashboard')->with('error', 'Profil investisseur introuvable.');
        }

        $mesOpportunites = DB::table('opportunites')
            ->join('artisans', 'opportunites.artisan_id', '=', 'artisans.id')
            ->join('users', 'artisans.user_id', '=', 'users.id')
            ->where('opportunites.investisseur_id', $profil->id)
            ->select('opportunites.*', 'users.name as artisan_name', 'artisans.specialite', 'artisans.ville')
            ->orderBy('opportunites.created_at', 'desc')
            ->get();

        return view('investisseur.opportunites', compact('mesOpportunites'));
    }
}