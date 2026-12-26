<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $table = 'order_items';

    // Colonnes EXACTEMENT comme dans ta table
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'quantity',
        'price',
        'subtotal',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price'    => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // alias "product" (anglais) ET "produit" si tu l'utilises ailleurs
    public function product(): BelongsTo
    {
        return $this->belongsTo(Produit::class, 'product_id');
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class, 'product_id');
    }
}
