<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Promotion;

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
        'stock'        => 'integer',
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
            : asset('images/logo2.png');
    }

    /* ====================== 🔥 PROMOTION SYSTEM ======================= */

    /** Retourne la promotion active la plus avantageuse */
    public function getActivePromoAttribute(): ?Promotion
    {
        $candidates = $this->promotions()->running()->get();
        if ($this->category) {
            $candidates = $candidates->merge($this->category->promotions()->running()->get());
        }
        $candidates = $candidates->merge(Promotion::running()->where('scope', 'global')->get());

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
        if ($this->is_promo && $this->prix_promo !== null) {
            return min((float) $this->prix, max(0, (float) $this->prix_promo));
        }

        return (float) $this->prix;
    }

    public function getPromoPriceAttribute(): ?float
    {
        $final = $this->final_price;
        return $final < (float) $this->prix ? $final : null;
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

}
