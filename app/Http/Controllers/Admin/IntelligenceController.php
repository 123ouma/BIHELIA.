<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class IntelligenceController extends Controller
{
    public function index()
    {
        return view('admin.intelligence', ['products' => Produit::orderBy('nom')->get()]);
    }

    public function stock(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:produits,id'],
            'delai_reappro' => ['required', 'integer', 'min:1', 'max:365'],
            'commandes_en_cours' => ['required', 'integer', 'min:0', 'max:1000000'],
        ]);
        $product = Produit::findOrFail($data['product_id']);
        $units = DB::table('order_items')->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('order_items.product_id', $product->id)
            ->whereIn('orders.status', ['confirmed', 'shipped', 'delivered'])
            ->where('orders.created_at', '>=', now()->subDays(30))
            ->sum('order_items.quantity');
        $payload = [
            'stock' => (int) $product->stock,
            'ventes_moyennes' => round($units / 30, 2),
            'delai_reappro' => (int) $data['delai_reappro'],
            'commandes_en_cours' => (int) $data['commandes_en_cours'],
            'promotion' => $product->promo_price !== null ? 1 : 0,
        ];
        return $this->callService('/predict', $payload, 'stock_result', ['product' => $product->nom, 'inputs' => $payload]);
    }

    public function sql(Request $request)
    {
        $data = $request->validate(['question' => ['required', 'string', 'max:350']]);
        return $this->callService('/ask', $data, 'sql_result');
    }

    private function callService(string $path, array $payload, string $key, array $context = [])
    {
        $token = config('bihelia_ai.token');
        if (strlen($token) < 32) {
            return back()->withInput()->withErrors(['ia' => 'Service IA non configuré.']);
        }
        try {
            $response = Http::acceptJson()->withHeaders(['X-BIHELIA-Token' => $token])
                ->connectTimeout(4)->timeout(75)
                ->post(rtrim(config('bihelia_ai.url'), '/').$path, $payload);
            if ($response->status() === 400) {
                return back()->withInput()->withErrors(['ia' => 'Question ou requête non autorisée.']);
            }
            if (!$response->successful() || !is_array($response->json())) {
                return back()->withInput()->withErrors(['ia' => 'Service IA indisponible ; aucun résultat calculé.']);
            }
            return back()->withInput()->with($key, array_merge($context, $response->json()));
        } catch (\Exception $exception) {
            return back()->withInput()->withErrors(['ia' => 'Service IA indisponible ; aucun résultat calculé.']);
        }
    }
}
