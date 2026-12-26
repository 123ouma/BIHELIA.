<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Promotion;
use App\Models\Coupon;
use Carbon\Carbon;

class CheckExpiredPromotions extends Command
{
    protected $signature = 'check:expired-promotions';
    protected $description = 'Désactive automatiquement les promotions et coupons expirés.';

    public function handle()
    {
        $now = Carbon::now();

        // 🔹 Désactiver les promotions expirées
        $expiredPromos = Promotion::where('active', true)
            ->whereNotNull('ends_at')
            ->where('ends_at', '<', $now)
            ->get();

        foreach ($expiredPromos as $promo) {
            $promo->update(['active' => false]);

            // Rendre les produits normaux à nouveau
            foreach ($promo->produits as $produit) {
                $produit->update([
                    'is_promo'   => false,
                    'prix_promo' => null,
                ]);
            }
        }

        // 🔹 Désactiver les coupons expirés
        Coupon::where('active', true)
            ->whereNotNull('ends_at')
            ->where('ends_at', '<', $now)
            ->update(['active' => false]);

        $this->info('✅ Promotions et coupons expirés désactivés avec succès.');
    }
}
