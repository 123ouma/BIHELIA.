<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Promotion;
use App\Models\Coupon;

class Produit extends Model
{
    protected $fillable = [
        'nom', 'description', 'type',
        'prix', 'disponible', 'images', 'ingredients', 'conseils',
        'is_populaire', 'is_nouveau', 'is_promo', 'prix_promo',
        'categorie_id', 'stock', 'type_id',
    ];

    protected $casts = [
        'images'       => 'array',
        'disponible'   => 'boolean',
        'is_populaire' => 'boolean',
        'is_nouveau'   => 'boolean',
        'is_promo'     => 'boolean',
        'prix'         => 'decimal:2',
        'prix_promo'   => 'decimal:2',
    ];

    /* ==================== 🔗 RELATIONS ==================== */

    public function category()
    {
        return $this->belongsTo(\App\Models\Categorie::class, 'categorie_id');
    }

    public function type()
    {
        return $this->belongsTo(\App\Models\TypeProduit::class, 'type_id');
    }

    public function orderItems()
    {
        return $this->hasMany(\App\Models\OrderItem::class, 'product_id');
    }

    public function promotions()
    {
        return $this->belongsToMany(
            Promotion::class,
            'promotion_product',
            'product_id',
            'promotion_id'
        );
    }

    /* ==================== 🖼️ HELPERS ==================== */

    public function getPrimaryImageAttribute(): ?string
    {
        if (is_array($this->images) && count($this->images)) return $this->images[0];
        if (is_string($this->images) && $this->images !== '') return $this->images;
        return null;
    }

    public function getImageUrlAttribute(): string
    {
        $file = $this->primary_image;
        return $file
            ? asset('storage/produits/' . $file)
            : asset('images/produits/placeholder.png');
    }

    /* ====================== 🔥 PROMOTION SYSTEM ======================= */

    /** Retourne la promotion active la plus avantageuse */
    public function getActivePromoAttribute(): ?Promotion
    {
        $candidates = collect();
        $today = now()->toDateString(); // 🔥 on compare par JOUR et non par heure

        // 🔹 Promotions liées au PRODUIT
        $productPromos = $this->promotions()
            ->where('active', true)
            ->where(function ($q) use ($today) {
                $q->whereNull('starts_at')
                  ->orWhereDate('starts_at', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('ends_at')
                  ->orWhereDate('ends_at', '>=', $today);
            })
            ->get();

        $candidates = $candidates->merge($productPromos);

        // 🔹 Promotions liées à la CATÉGORIE
        if ($this->category) {
            $categoryPromos = $this->category->promotions()
                ->where('active', true)
                ->where(function ($q) use ($today) {
                    $q->whereNull('starts_at')
                      ->orWhereDate('starts_at', '<=', $today);
                })
                ->where(function ($q) use ($today) {
                    $q->whereNull('ends_at')
                      ->orWhereDate('ends_at', '>=', $today);
                })
                ->get();

            $candidates = $candidates->merge($categoryPromos);
        }

        // 🔹 Promotions GLOBALES (running)
        $globalPromos = Promotion::running()->where('scope', 'global')->get();
        $candidates = $candidates->merge($globalPromos);

        if ($candidates->isEmpty()) return null;

        $base = (float) $this->prix;

        // 🔥 On choisit la promo qui donne la plus grande réduction
        return $candidates->sortByDesc(function ($promo) use ($base) {
            return $promo->discount_type === 'percent'
                ? ($promo->discount_value / 100) * $base
                : (float) $promo->discount_value;
        })->first();
    }

    /** Prix final appliqué */
    public function getFinalPriceAttribute(): float
    {
        $promo = $this->active_promo;

        if ($promo) {
            $price = (float) $this->prix;

            $discount = $promo->discount_type === 'percent'
                ? ($promo->discount_value / 100) * $price
                : (float) $promo->discount_value;

            return round(max(0, $price - $discount), 2);
        }

        // Promotion manuelle (champ prix_promo)
        if ($this->is_promo && $this->prix_promo) {
            return (float) $this->prix_promo;
        }

        return (float) $this->prix;
    }

    /** Badge d’affichage (-5%, -3 TND) */
    public function getPromoBadgeAttribute(): ?string
    {
        $promo = $this->active_promo;
        if (!$promo) return null;

        $value = rtrim(rtrim(number_format($promo->discount_value, 2, '.', ''), '0'), '.');

        return $promo->discount_type === 'percent'
            ? "-{$value}%"
            : "-{$value} TND";
    }

    /* ====================== COUPON SYSTEM ====================== */

    public function appliquerCoupon(Request $request)
    {
        $code = trim($request->input('code'));
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) return back()->with('error_coupon', 'Code promo invalide.');
        if (!$coupon->active) return back()->with('error_coupon', 'Coupon inactif.');

        $now = Carbon::now();
        if ($coupon->starts_at && $now->lt($coupon->starts_at))
            return back()->with('error_coupon', 'Coupon pas encore valide.');

        if ($coupon->ends_at && $now->gt($coupon->ends_at))
            return back()->with('error_coupon', 'Coupon expiré.');

        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit)
            return back()->with('error_coupon', 'Limite d\'utilisation atteinte.');

        session(['coupon' => [
            'code' => $coupon->code,
            'discount_type' => $coupon->discount_type,
            'discount_value' => $coupon->discount_value,
        ]]);

        return back()->with('success', 'Coupon appliqué avec succès !');
    }
}
