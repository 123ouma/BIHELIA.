<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Categorie extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected $fillable = ['nom','slug','description'];

    public function produits()
    {
        return $this->hasMany(\App\Models\Produit::class, 'categorie_id');
    }
    public function promotions()
    {
        return $this->belongsToMany(
            \App\Models\Promotion::class,
            'promotion_category',   // table pivot catégories <-> promotions
            'category_id',          // FK vers categories
            'promotion_id'          // FK vers promotions
        );
    }
}
