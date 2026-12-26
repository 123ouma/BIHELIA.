<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;   // important
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
 use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Attributs assignables en masse.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        // 'is_admin', // décommente si tu as cette colonne
    ];

    /**
     * Attributs cachés.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        // 'password' => 'hashed', // active si tu es sur Laravel 10+
    ];

    /**
     * Relations.
     */
    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class);
    }

    public function sendPasswordResetNotification($token): void
{
    $this->notify(new \App\Notifications\ResetPasswordNotification($token));

}
}
