<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Afficher la liste des commandes
     */
    public function index()
    {
        // Récupère les commandes avec l'utilisateur associé
        $commandes = Order::with('user')->latest()->paginate(20);
        return view('admin.commandes.index', compact('commandes'));
    }

    /**
     * Afficher le détail d'une commande
     */
    public function show(Order $commande)
    {
        // Charge aussi les infos du user et les items
        $commande->load('user', 'items');
        return view('admin.commandes.show', compact('commande'));
    }

    /**
     * Mettre à jour le statut d'une commande
     */
    public function update(Request $request, Order $commande)
    {
        // Validation stricte des statuts
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,delivered,cancelled',
        ]);

        $commande->update($data);

        return back()->with('success', 'Statut mis à jour avec succès.');
    }

    /**
     * Supprimer une commande
     */
    public function destroy(Order $commande)
    {
        try {
            $commande->delete();
            return redirect()
                ->route('admin.commandes.index')
                ->with('success', 'Commande supprimée avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression de la commande.');
        }
    }
}
