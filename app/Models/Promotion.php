<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Promotion extends Model
{
    protected $fillable = [
        'nom',
        'discount_type',   // percent | amount
        'discount_value',  // valeur reduc
        'scope',           // all | category | product
        'starts_at',
        'ends_at',
        'active',
    ];

    protected $casts = [
        'starts_at'      => 'datetime',
        'ends_at'        => 'datetime',
        'active'         => 'boolean',
        'discount_value' => 'decimal:2',
    ];

    /**
     * Produits liés via pivot promotion_product
     * (promotion_id, product_id)
     */
    public function produits(): BelongsToMany
    {
        return $this->belongsToMany(
            Produit::class,
            'promotion_product',
            'promotion_id',
            'product_id'
        );
    }

    /**
     * Catégories liées via pivot promotion_category
     * (promotion_id, category_id)
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            Categorie::class,
            'promotion_category',
            'promotion_id',
            'category_id'
        );
    }

    /**
     * Scope : promo active et valide dans le temps
     */
    public function scopeRunning($q)
    {
        return $q->where('active', true)
                 ->where(function($qq) {
                     $qq->whereNull('starts_at')
                        ->orWhere('starts_at', '<=', now());
                 })
                 ->where(function($qq) {
                     $qq->whereNull('ends_at')
                        ->orWhere('ends_at', '>=', now());
                 });
    }
}
