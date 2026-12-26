<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produit;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmed;

class ProduitController extends Controller
{
    /** Liste publique des produits */
    public function index(Request $request)
    {
        $q = Produit::query()
            ->where('disponible', true) // ✅ Afficher uniquement les produits disponibles
            ->with([
                'promotions' => fn($q) => $q->running(),
                'category.promotions' => fn($q) => $q->running(),
            ]);

        // Filtres
        if ($request->filled('categorie_id')) {
            $q->where('categorie_id', (int) $request->categorie_id);
        } elseif ($request->filled('categorie')) {
            $q->where('categorie', (string) $request->string('categorie'));
        }

        if ($request->filled('type')) {
            $q->where('type', $request->type);
        }

        if ($request->filled('q')) {
            $q->where('nom', 'like', '%'.$request->q.'%');
        }

        // Tri
        if ($request->tri === 'prix_asc') {
            $q->orderBy('prix', 'asc');
        } elseif ($request->tri === 'prix_desc') {
            $q->orderBy('prix', 'desc');
        } else {
            $q->latest();
        }

        $produits = $q->paginate(12)->appends($request->query());
        $categories = Categorie::orderBy('nom')->get();

        return view('products.index', compact('produits', 'categories'));
    }

    /** Détail produit */
    public function show($id)
    {
        $produit = Produit::where('disponible', true)
            ->with([
                'promotions' => fn($q) => $q->running(),
                'category.promotions' => fn($q) => $q->running(),
            ])
            ->findOrFail($id);

        return view('products.show', compact('produit'));
    }

    /** Ajouter au panier */
    public function ajouterAuPanier($id)
    {
        $produit = Produit::findOrFail($id);

        if (!$produit->disponible) {
            return back()->with('error', 'Ce produit est en rupture de stock.');
        }

        $panier = session()->get('panier', []);
        $panier[$id] = ($panier[$id] ?? 0) + 1;
        session(['panier' => $panier]);

        return back()->with('success', 'Produit ajouté au panier.');
    }

    /** Afficher le panier */
    public function panier()
    {
        $panier = session()->get('panier', []);
        $produits = empty($panier)
            ? collect()
            : Produit::whereIn('id', array_keys($panier))
                ->with(['promotions' => fn($q) => $q->running(),
                        'category.promotions' => fn($q) => $q->running()])
                ->get();

        $total = 0;
        foreach ($produits as $p) {
            $qte = (int) ($panier[$p->id] ?? 0);
            $total += $p->final_price * $qte;
        }

        // ✅ Application du coupon
        $coupon = session('coupon');
        if ($coupon) {
            if ($coupon['discount_type'] === 'percent') {
                $total -= ($total * $coupon['discount_value'] / 100);
            } elseif ($coupon['discount_type'] === 'fixed') {
                $total -= $coupon['discount_value'];
            }
            $total = max($total, 0);
        }

        return view('products.panier', compact('produits', 'panier', 'total'));
    }

    /** Modifier quantité */
    public function updateQuantite(Request $request, $id)
    {
        $quantite = max((int) $request->input('quantite', 1), 1);
        $panier = session()->get('panier', []);

        if (isset($panier[$id])) {
            $panier[$id] = $quantite;
            session(['panier' => $panier]);
        }

        return redirect()->route('panier')->with('success', 'Quantité mise à jour.');
    }

    /** Supprimer produit du panier */
    public function supprimer($id)
    {
        $panier = session()->get('panier', []);
        unset($panier[$id]);
        session(['panier' => $panier]);

        return redirect()->route('panier')->with('success', 'Produit retiré du panier.');
    }

    /** Vider panier */
    public function viderPanier()
    {
        session()->forget(['panier', 'coupon']);
        return back()->with('success', 'Panier vidé avec succès.');
    }

    /** ✅ Appliquer un coupon */
    public function appliquerCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
        ]);

        $coupon = Coupon::where('code', trim($request->code))
            ->where('active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->first();

        if (!$coupon) {
            return back()->with('error', 'Ce coupon est invalide ou expiré.');
        }

        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return back()->with('error', 'Ce coupon a atteint sa limite d’utilisation.');
        }

        // ✅ Enregistrement en session
        session([
            'coupon' => [
                'code' => $coupon->code,
                'discount_type' => $coupon->discount_type,
                'discount_value' => $coupon->discount_value,
            ]
        ]);

        return back()->with('success', 'Coupon appliqué avec succès !');
    }

    /** Page de paiement */
    public function checkout()
    {
        $panier = session()->get('panier', []);
        if (empty($panier)) {
            return redirect()->route('products.index')->with('error', 'Votre panier est vide.');
        }

        $produits = Produit::whereIn('id', array_keys($panier))
            ->with(['promotions' => fn($q) => $q->running(),
                    'category.promotions' => fn($q) => $q->running()])
            ->get();

        $fraisLivraison = 7.000;
        $totalProduits = 0;

        foreach ($produits as $p) {
            $totalProduits += $p->final_price * (int) ($panier[$p->id] ?? 0);
        }

        $coupon = session('coupon');
        if ($coupon) {
            if ($coupon['discount_type'] === 'percent') {
                $totalProduits -= ($totalProduits * $coupon['discount_value'] / 100);
            } elseif ($coupon['discount_type'] === 'fixed') {
                $totalProduits -= $coupon['discount_value'];
            }
            $totalProduits = max($totalProduits, 0);
        }

        $totalFinal = $totalProduits + $fraisLivraison;

        return view('products.checkout', compact(
            'produits', 'panier', 'fraisLivraison', 'totalProduits', 'totalFinal'
        ));
    }

    /** Paiement + enregistrement commande */
    public function payer(Request $request)
    {
        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'payment_mode' => ['required', 'in:cash,carte'],
        ]);

        $panier = session()->get('panier', []);
        if (empty($panier)) {
            return redirect()->route('products.index')->with('error', 'Panier vide.');
        }

        $produits = Produit::whereIn('id', array_keys($panier))
            ->with(['promotions' => fn($q) => $q->running()])
            ->get();

        $fraisLivraison = 7.000;
        $totalProduits = 0;

        foreach ($produits as $p) {
            $totalProduits += $p->final_price * (int) ($panier[$p->id] ?? 0);
        }

        $coupon = session('coupon');
        if ($coupon) {
            if ($coupon['discount_type'] === 'percent') {
                $totalProduits -= ($totalProduits * $coupon['discount_value'] / 100);
            } elseif ($coupon['discount_type'] === 'fixed') {
                $totalProduits -= $coupon['discount_value'];
            }
            $totalProduits = max($totalProduits, 0);
        }

        $totalFinal = $totalProduits + $fraisLivraison;

        DB::transaction(function () use ($produits, $panier, $totalFinal, $request) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'address' => $request->address,
                'payment_mode' => $request->payment_mode,
                'status' => 'pending',
                'total' => $totalFinal,
            ]);

            foreach ($produits as $p) {
                $qte = (int) ($panier[$p->id] ?? 0);
                if ($qte <= 0) continue;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $p->id,
                    'product_name' => $p->nom,
                    'price' => $p->final_price,
                    'quantity' => $qte,
                    'subtotal' => $p->final_price * $qte,
                ]);
            }

            try {
                Mail::to($order->email)->send(new OrderConfirmed($order));
            } catch (\Throwable $e) {
                // on ignore les erreurs email
            }
        });

        session()->forget(['panier', 'coupon']);

        return redirect()->route('products.index')->with('success', 'Commande confirmée. Merci !');
    }
}
