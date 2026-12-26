<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Order;
use App\Models\User;
use App\Models\Categorie;
use App\Models\TypeProduit;
use App\Models\Coupon;
use App\Models\ContactMessage;


class DashboardController extends Controller
{
   public function index()
{
    $stats = [
        'produits'        => Produit::count(),
        'categories'      => Categorie::count(),
        'types'           => TypeProduit::count(),
        'commandes'       => Order::count(),
        'ventesMois'      => Order::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('total'),
        'clients'         => \App\Models\User::count(),
        'messages_non_lus'=> ContactMessage::where('status','new')->count(),
    ];

    $labelsStatut = [
        'pending'   => 'En attente',
        'confirmed' => 'Confirmée',
        'shipped'   => 'Expédiée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
    ];

    $parStatut = Order::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c','status');

    return view('admin.dashboard', [
        'stats'            => $stats,
        'labelsStatut'     => $labelsStatut,
        'parStatut'        => $parStatut,
        'dernieresCommandes' => Order::latest()->with('user')->limit(8)->get(),
        'produitsRecents'    => Produit::latest()->limit(6)->get(),
        'couponsRecents'     => (class_exists(Coupon::class) ? Coupon::latest()->limit(6)->get() : collect()),
        'derniersMessages'   => (class_exists(ContactMessage::class) ? ContactMessage::latest()->limit(6)->get() : collect()),
    ]);
}
}
