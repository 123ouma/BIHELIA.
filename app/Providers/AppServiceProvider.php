<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // rien ici pour l’instant
    }

    public function boot(): void
{
    // Base des URLs depuis APP_URL
    $appUrl = rtrim((string) config('app.url'), '/');
    if ($appUrl !== '') {
        URL::forceRootUrl($appUrl);
        Log::debug('[boot] forceRootUrl', ['app_url' => $appUrl]);
    }

    // Forcer HTTPS uniquement en prod
    if (app()->environment('production')) {
        URL::forceScheme('https');
    }

    // Générer une URL ABSOLUE et l’injecter dans l’email
    ResetPassword::toMailUsing(function ($notifiable, string $token) {
        // construit: http://127.0.0.1:8000/reset-password/<token>?email=<mail>
        $url = url("/reset-password/{$token}") . '?email=' . urlencode($notifiable->email);
        Log::debug('[reset-link][toMailUsing]', ['final_url' => $url, 'user' => $notifiable->email]);

        return (new MailMessage)
            ->subject('Réinitialisation de votre mot de passe')
            ->greeting('Bonjour,')
            ->line("Vous avez demandé la réinitialisation de votre mot de passe.")
            ->action('Réinitialiser mon mot de passe', $url)
            ->line("Si vous n’êtes pas à l’origine de cette demande, ignorez cet email.")
            ->line("Lien direct : {$url}");
    });

}}
