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
            ->where('disponible', true)->where('stock', '>', 0)
            ->with([
                'promotions' => fn($q) => $q->running(),
                'category.promotions' => fn($q) => $q->running(),
            ]);

        // Filtres
        if ($request->filled('categorie_id')) {
            $q->where('categorie_id', (int) $request->categorie_id);
        } elseif ($request->filled('categorie')) {
            $q->whereHas('category', fn($c) => $c->where('nom', (string) $request->string('categorie')));
        }

        if ($request->filled('type')) {
            $q->where('type', $request->type);
        }

        if ($request->filled('q')) {
            $term = (string) $request->string('q');
            $q->where(fn($query) => $query->where('nom', 'like', '%'.$term.'%')->orWhere('description', 'like', '%'.$term.'%'));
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
        $produit = Produit::where('disponible', true)->where('stock', '>', 0)
            ->with([
                'promotions' => fn($q) => $q->running(),
                'category.promotions' => fn($q) => $q->running(),
            ])
            ->findOrFail($id);

        return view('products.show', compact('produit'));
    }

    public function ajouterAuPanier($id)
    {
        $produit = Produit::findOrFail($id);
        $panier = session('panier', []);
        $quantity = (int) ($panier[$id] ?? 0) + 1;
        if (!$produit->disponible || $quantity > $produit->stock) {
            return back()->with('error', 'Quantité indisponible.');
        }
        $panier[$id] = $quantity;
        session(['panier' => $panier]);
        return back()->with('success', 'Produit ajouté au panier.');
    }

    public function panier()
    {
        $panier = session('panier', []);
        $produits = Produit::whereIn('id', array_keys($panier))->get();
        $coupon = $this->refreshCoupon();
        $totalAvantCoupon = $this->subtotal($produits, $panier);
        $total = $coupon ? $coupon->applyTo($totalAvantCoupon) : $totalAvantCoupon;
        return view('products.panier', compact('produits', 'panier', 'total', 'totalAvantCoupon'));
    }

    public function updateQuantite(Request $request, $id)
    {
        $request->validate(['quantite' => 'required|integer|min:0|max:1000000']);
        $quantite = max((int) $request->input('quantite'), 1);
        $panier = session('panier', []);
        if (isset($panier[$id])) {
            $produit = Produit::findOrFail($id);
            if (!$produit->disponible || $quantite > $produit->stock) {
                return back()->with('error', 'Quantité indisponible.');
            }
            $panier[$id] = $quantite;
            session(['panier' => $panier]);
        }
        return redirect()->route('panier')->with('success', 'Quantité mise à jour.');
    }

    public function supprimer($id)
    {
        $panier = session('panier', []);
        unset($panier[$id]);
        session(['panier' => $panier]);
        if (!$panier) session()->forget('coupon');
        return redirect()->route('panier')->with('success', 'Produit retiré du panier.');
    }

    public function viderPanier()
    {
        session()->forget(['panier', 'coupon']);
        return back()->with('success', 'Panier vidé.');
    }

    public function appliquerCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string|max:50']);
        session()->forget('coupon');
        if (!session('panier', [])) return back()->with('error', 'Panier vide.');
        $coupon = Coupon::where('code', trim($request->code))->first();
        if (!$coupon || !$coupon->isUsable()) {
            return back()->with('error', 'Coupon invalide, expiré ou épuisé.');
        }
        $this->rememberCoupon($coupon);
        return back()->with('success', 'Coupon appliqué avec succès !');
    }

    private function rememberCoupon(Coupon $coupon): void
    {
        session(['coupon' => $coupon->only(['code', 'discount_type', 'discount_value'])]);
    }

    private function refreshCoupon(): ?Coupon
    {
        $code = session('coupon.code');
        if (!$code) return null;
        $coupon = Coupon::where('code', $code)->first();
        if (!$coupon || !$coupon->isUsable()) {
            session()->forget('coupon');
            session()->flash('error', 'Coupon devenu invalide.');
            return null;
        }
        $this->rememberCoupon($coupon);
        return $coupon;
    }

    private function subtotal($produits, array $panier): float
    {
        return round($produits->sum(fn($p) => $p->final_price * (int) ($panier[$p->id] ?? 0)), 2);
    }

    private function availableCart($produits, array $panier): bool
    {
        return count($panier) > 0 && $produits->count() === count($panier)
            && $produits->every(fn($p) => $p->disponible
                && (int) $panier[$p->id] >= 1 && (int) $panier[$p->id] <= $p->stock);
    }

    public function checkout()
    {
        $panier = session('panier', []);
        $produits = Produit::whereIn('id', array_keys($panier))->get();
        if (!$this->availableCart($produits, $panier)) {
            return redirect()->route('panier')->with('error', 'Panier vide ou quantité indisponible.');
        }
        $coupon = $this->refreshCoupon();
        $fraisLivraison = 7.0;
        $totalAvantCoupon = $this->subtotal($produits, $panier);
        $totalProduits = $coupon ? $coupon->applyTo($totalAvantCoupon) : $totalAvantCoupon;
        $totalFinal = round($totalProduits + $fraisLivraison, 2);
        return view('products.checkout', compact('produits', 'panier', 'fraisLivraison',
            'totalAvantCoupon', 'totalProduits', 'totalFinal'));
    }

    public function payer(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'payment_mode' => ['required', 'in:cash,carte'],
        ]);
        $panier = session('panier', []);
        $code = session('coupon.code');
        try {
            $order = DB::transaction(function () use ($panier, $code, $data) {
                $produits = Produit::whereIn('id', array_keys($panier))->orderBy('id')->lockForUpdate()->get();
                if (!$this->availableCart($produits, $panier)) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['panier' => 'Panier vide ou quantité indisponible.']);
                }
                $coupon = $code ? Coupon::where('code', $code)->lockForUpdate()->first() : null;
                if ($code && (!$coupon || !$coupon->isUsable())) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['coupon' => 'Coupon invalide : veuillez vérifier votre panier.']);
                }
                $prices = $produits->mapWithKeys(fn($p) => [$p->id => $p->final_price]);
                $subtotal = round($produits->sum(fn($p) => $prices[$p->id] * (int) $panier[$p->id]), 2);
                $total = $coupon ? $coupon->applyTo($subtotal) : $subtotal;
                $order = Order::create($data + [
                    'user_id' => Auth::id(), 'status' => 'pending', 'total' => round($total + 7, 2),
                ]);
                foreach ($produits as $p) {
                    $quantity = (int) $panier[$p->id];
                    OrderItem::create([
                        'order_id' => $order->id, 'product_id' => $p->id, 'product_name' => $p->nom,
                        'price' => $prices[$p->id], 'quantity' => $quantity,
                        'subtotal' => round($prices[$p->id] * $quantity, 2),
                    ]);
                    $p->decrement('stock', $quantity);
                }
                if ($coupon) $coupon->increment('used_count');
                return $order;
            }, 3);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if (isset($e->errors()['coupon'])) session()->forget('coupon');
            return redirect()->route('panier')->with('error', $e->getMessage());
        }
        session()->forget(['panier', 'coupon']);
        try {
            Mail::to($order->email)->send(new OrderConfirmed($order));
        } catch (\Throwable $e) {
            report($e);
        }
        return redirect()->route('products.index')->with('success', 'Commande enregistrée.');
    }
}
