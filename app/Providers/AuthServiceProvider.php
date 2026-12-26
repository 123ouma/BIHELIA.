<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Email de réinitialisation du mot de passe
        ResetPassword::toMailUsing(function ($notifiable, $url) {
            return (new MailMessage)
                ->subject('Réinitialisation de votre mot de passe')
                ->greeting('Bonjour,')
                ->line('Vous recevez cet e-mail car nous avons reçu une demande de réinitialisation de mot de passe pour votre compte.')
                ->action('Réinitialiser mon mot de passe', $url)
                ->line('Si vous n’êtes pas à l’origine de cette demande, aucune action n’est requise.');
        });

        // Email de vérification
        VerifyEmail::toMailUsing(function ($notifiable, $url) {
            return (new MailMessage)
                ->subject('Vérifiez votre adresse e-mail')
                ->greeting('Bienvenue chez BIHELIA !')
                ->line('Merci de confirmer votre adresse e-mail en cliquant sur le bouton ci-dessous.')
                ->action('Vérifier mon e-mail', $url)
                ->line('Si vous n’avez pas créé de compte, ignorez cet e-mail.');
        });
    }
}
