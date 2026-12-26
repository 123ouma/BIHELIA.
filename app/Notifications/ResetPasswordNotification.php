<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public string $token;

    public function __construct(string $token)
    {
        $this->token = $token;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // URL ABSOLUE et correcte (Breeze): /reset-password/{token}?email=...
        $url = url("/reset-password/{$this->token}") . '?email=' . urlencode($notifiable->email);

        return (new MailMessage)
            ->subject('Réinitialisation de votre mot de passe')
            ->greeting('Bonjour,')
            ->line("Vous recevez cet e-mail car nous avons reçu une demande de réinitialisation de mot de passe pour votre compte.")
            ->action('Réinitialiser mon mot de passe', $url)
            ->line("Si vous n’êtes pas à l’origine de cette demande, aucune action n’est requise.")
            ->line("Lien direct : {$url}"); // visible si le bouton est bloqué
    }
}
