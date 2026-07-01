<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use FedaPay\FedaPay;
use FedaPay\Transaction;
use App\Models\Commande;
use App\Models\User;
use App\Notifications\OperationalNotification;
use Exception;

class PaymentController extends Controller
{
    // 1. Envoyer le montant de la commande à FedaPay
    public function initiatePayment($commandeId)
    {
        $commande = Commande::findOrFail($commandeId);

        FedaPay::setApiKey(env('FEDAPAY_SECRET_KEY'));
        FedaPay::setEnvironment(env('FEDAPAY_ENVIRONMENT'));

        try {
            $transaction = Transaction::create([
                'description' => "Paiement de la commande #" . $commande->id,
                'amount' => (int) $commande->montant_total,
                'currency' => ['iso' => 'XOF'],
                'callback_url' => url('/payment/callback?commande_id=' . $commande->id),
                'customer' => [
                    'firstname' => auth()->user()->name,
                    'email' => auth()->user()->email
                ]
            ]);

            $token = $transaction->generateToken();
            return redirect()->away($token->url);

        } catch (Exception $e) {
            return back()->with('error', "Impossible de lancer le paiement : " . $e->getMessage());
        }
    }

    // 2. Traiter le retour après la saisie du code PIN Mobile Money
    public function paymentCallback(Request $request)
    {
        $commandeId = $request->query('commande_id');
        $status = $request->query('status'); // Reçoit 'approved' ou 'canceled'

        $commande = Commande::findOrFail($commandeId);

        if ($status === 'approved') {
            // Le paiement est validé !
            $commande->update(['statut' => 'terminee']); 

            // Calcul fictif d'une commission de 10% pour la plateforme
            $commission = $commande->montant_total * 0.10;

            // ─── 1. ALERTE POUR LE CLIENT (L'acheteur) ───
            $clientUser = auth()->user();
            if ($clientUser) {
                $clientUser->notify(new OperationalNotification(
                    'Paiement validé ! 🎉',
                    'Votre paiement de ' . number_format($commande->montant_total, 0, ',', ' ') . ' FCFA a été reçu. L\'artisan prépare votre commande.',
                    '/'
                ));
            }

            // ─── 2. ALERTE POUR L'ARTISAN (Le vendeur) ───
            $artisanUser = $commande->artisan->user ?? null;
            if ($artisanUser) {
                $artisanUser->notify(new OperationalNotification(
                    'Vous avez une nouvelle vente ! 💰',
                    'Un client vient de payer ' . number_format($commande->montant_total, 0, ',', ' ') . ' FCFA pour votre produit. Veuillez traiter le colis.',
                    '/artisan/dashboard'
                ));
            }

            // ─── 3. ALERTE POUR LES ADMINISTRATEURS (La gestion) ───
            $admins = User::getAdmins();
            foreach ($admins as $admin) {
                $admin->notify(new OperationalNotification(
                    'Système : Nouvelle transaction validée',
                    'La commande #' . $commande->id . ' a été réglée. Volume : ' . $commande->montant_total . ' FCFA. Commission plateforme : ' . $commission . ' FCFA.',
                    '/admin/dashboard'
                ));
            }

            // ─── 4. ALERTE POUR LES INVESTISSEURS (Le suivi financier) ───
            $investors = User::getInvestors();
            foreach ($investors as $investor) {
                $investor->notify(new OperationalNotification(
                    'Rapport Financier : Nouveau Flux',
                    'Une vente vient d\'être opérée sur la marketplace. Volume brut généré : ' . $commande->montant_total . ' FCFA.',
                    '/investisseur/dashboard'
                ));
            }

            // Redirection finale et sécurisée vers l'accueil
            return redirect('/')->with('success', 'Votre paiement a été encaissé avec succès !');
        }

        // Si le paiement a été annulé ou a échoué
        return redirect('/')->with('error', 'Le paiement a été annulé ou a échoué.');
    }
}
