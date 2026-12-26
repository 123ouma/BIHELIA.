<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Produit;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Carbon\Carbon;

class PromotionController extends Controller
{
    public function index()
    {
        // 🔁 Désactive automatiquement les promos expirées
        $this->disableExpiredPromotions();

        $promotions = Promotion::latest()->paginate(20);
        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        $promotion  = new Promotion();
        $produits   = Produit::orderBy('nom')->get();
        $categories = Categorie::orderBy('nom')->get();

        return view('admin.promotions.create', compact('promotion', 'produits', 'categories'));
    }

    public function edit(Promotion $promotion)
    {
        $produits   = Produit::orderBy('nom')->get();
        $categories = Categorie::orderBy('nom')->get();

        return view('admin.promotions.edit', compact('promotion', 'produits', 'categories'));
    }

    public function store(Request $request)
    {
        $data   = $this->validateData($request);

        $fields = Arr::only($data, [
            'nom', 'discount_type', 'discount_value',
            'scope', 'starts_at', 'ends_at', 'active',
        ]);

        // 🔧 Si l’admin entre 0.2 pour 20%, on convertit
        if ($fields['discount_type'] === 'percent' && $fields['discount_value'] > 0 && $fields['discount_value'] <= 1) {
            $fields['discount_value'] = $fields['discount_value'] * 100;
        }

        $promotion = Promotion::create($fields);
        $this->syncCibles($promotion, $request);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', '✅ Promotion créée avec succès.');
    }

    public function update(Request $request, Promotion $promotion)
    {
        $data   = $this->validateData($request, $promotion->id);

        $fields = Arr::only($data, [
            'nom', 'discount_type', 'discount_value',
            'scope', 'starts_at', 'ends_at', 'active',
        ]);

        if ($fields['discount_type'] === 'percent' && $fields['discount_value'] > 0 && $fields['discount_value'] <= 1) {
            $fields['discount_value'] = $fields['discount_value'] * 100;
        }

        $promotion->update($fields);
        $this->syncCibles($promotion, $request);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', '✅ Promotion mise à jour.');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->produits()->detach();
        $promotion->categories()->detach();
        $promotion->delete();

        return back()->with('success', '🗑️ Promotion supprimée.');
    }

    private function validateData(Request $request, $id = null): array
    {
        $rules = [
            'nom'            => ['required', 'string', 'max:255'],
            'discount_type'  => ['required', 'in:percent,amount'],
            'discount_value' => ['required', 'numeric', 'min:0.01'],
            'scope'          => ['required', 'in:product,category,global'],
            'starts_at'      => ['nullable', 'date'],
            'ends_at'        => ['nullable', 'date', 'after_or_equal:starts_at'],
            'active'         => ['nullable', 'boolean'],

            'product_ids'    => ['nullable', 'array'],
            'product_ids.*'  => ['integer', 'exists:produits,id'],
            'category_ids'   => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
        ];

        if ($request->input('scope') === 'product') {
            $rules['product_ids'] = ['required', 'array', 'min:1'];
        }
        if ($request->input('scope') === 'category') {
            $rules['category_ids'] = ['required', 'array', 'min:1'];
        }

        $data = $request->validate($rules);
        $data['active'] = $request->boolean('active');

        return $data;
    }

    private function syncCibles(Promotion $promotion, Request $request): void
    {
        $promotion->produits()->detach();
        $promotion->categories()->detach();

        if ($promotion->scope === 'product') {
            $promotion->produits()->sync($request->input('product_ids', []));
        } elseif ($promotion->scope === 'category') {
            $promotion->categories()->sync($request->input('category_ids', []));
        }
    }

    /** 🔄 Désactive les promotions expirées automatiquement */
    private function disableExpiredPromotions(): void
    {
        Promotion::where('active', true)
            ->whereNotNull('ends_at')
            ->where('ends_at', '<', Carbon::now())
            ->update(['active' => false]);
    }
}
