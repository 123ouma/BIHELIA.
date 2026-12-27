<?php

namespace App\Http\Controllers;

use App\Models\Produit;

class HomeController extends Controller
{
    public function index()
    {
        // Produits populaires
        $populaires = Produit::where('disponible', true)->where('stock', '>', 0)->where('is_populaire', 1)
            ->orderBy('updated_at', 'desc')
            ->take(8)
            ->get();

        // Nouveautés
        $nouveautes = Produit::where('disponible', true)->where('stock', '>', 0)->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        // Promotions via table pivot + scope running()
        $promotions = Produit::where('disponible', true)->where('stock', '>', 0)->whereHas('promotions', function ($q) {
                $q->running();   // 🔥 promotions actives uniquement
            })
            ->with('promotions')
            ->orderBy('updated_at', 'desc')
            ->take(8)
            ->get();

        return view('home', [
            'populaires' => $populaires,
            'nouveautes' => $nouveautes,
            'promotions' => $promotions,
        ]);
    }
}
