<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Exception;

class GoogleController extends Controller
{
    // 1. Rediriger l'utilisateur vers Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // 2. Gérer le retour de Google
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // On cherche si l'email de cette personne existe déjà sur votre site
            $user = User::where('email', $googleUser->email)->first();

            if ($user) {
                // Si l'utilisateur s'était déjà inscrit, on s'assure que son google_id est enregistré
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleUser->id]);
                }
                // On le connecte directement
                Auth::login($user);
            } else {
                // Si l'adresse email n'existe pas du tout, on lui crée un compte automatique
                $newUser = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'password' => null, // Aucun mot de passe requis
                ]);

                Auth::login($newUser);
            }

            // Redirection finale vers l'accueil ou le tableau de bord
            return redirect()->intended('/dashboard');

        } //--catch (Exception $e) {
          //  return redirect('/login')->with('error', 'La connexion avec Google a échoué.');
       // }

                    catch (Exception $e) {
            // Supprimez temporairement la redirection et demandez à voir l'erreur réelle :
            dd($e->getMessage(), $e->getTraceAsString());
        


    }
}
