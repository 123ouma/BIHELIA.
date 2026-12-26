<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeProduit extends Model
{
    protected $table = 'types';

    protected $fillable = ['nom','slug'];

    public function produits()
    {
        return $this->hasMany(Produit::class, 'type_id');
    }
}
