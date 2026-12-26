<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order; // adapte le nom du modèle si besoin

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // commandes de l’utilisateur
        $orders = Order::where('user_id', $user->id)
            ->latest()
            ->paginate(6);

        // petits KPIs (optionnels)
        $totalOrders   = $orders->total(); // via paginator
        $totalSpent    = Order::where('user_id', $user->id)->sum('total'); // corrigé : utilise la colonne réelle
        $openOrders    = Order::where('user_id', $user->id)
                            ->whereIn('status', ['en_attente','confirmee','expediee'])
                            ->count();

        return view('dashboard', compact('user','orders','totalOrders','totalSpent','openOrders'));
    }
}

