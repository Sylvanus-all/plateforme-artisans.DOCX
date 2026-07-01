<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OperationalNotification extends Notification
{
    use Queueable;

    protected $titre;
    protected $message;
    protected $urlAction;

    // Le constructeur reçoit le texte personnalisé à chaque opération
    public function __construct($titre, $message, $urlAction = '#')
    {
        $this->titre = $titre;
        $this->message = $message;
        $this->urlAction = $urlAction;
    }

    // On définit les canaux : 'database' (sur le site) et 'mail' (par email)
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    // Structure du message envoyé par Email
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject($this->titre)
                    ->greeting('Bonjour ' . $notifiable->name . ',')
                    ->line($this->message)
                    ->action('Voir les détails', url($this->urlAction))
                    ->line('Merci d\'utiliser notre plateforme d\'artisanat !');
    }

    // Structure du message stocké dans la Base de Données (pour le site)
    public function toArray(object $notifiable): array
    {
        return [
            'titre' => $this->titre,
            'message' => $this->message,
            'url_action' => $this->urlAction,
        ];
    }
}
