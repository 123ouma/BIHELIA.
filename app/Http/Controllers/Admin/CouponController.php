<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CouponController extends Controller
{
    /** ===============================================
     * 🔹 Liste des coupons (avec vérification expiration)
     * =============================================== */
    public function index()
    {
        // 🔁 Vérifie et désactive les coupons expirés
        $this->updateExpiredCoupons();

        $coupons = Coupon::latest()->paginate(20);
        return view('admin.coupons.index', compact('coupons'));
    }

    /** ===============================================
     * 🔹 Formulaire de création
     * =============================================== */
    public function create()
    {
        return view('admin.coupons.create');
    }

    /** ===============================================
     * 🔹 Enregistrement d’un nouveau coupon
     * =============================================== */
    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'discount_type' => 'required|in:percent,amount',
            'discount_value' => ['required','numeric','min:0.01','max:999999.99', function ($attribute, $value, $fail) use ($request) {
                if ($request->input('discount_type') === 'percent' && $value > 100) $fail('Remise maximale : 100 %.');
            }],
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'usage_limit' => 'nullable|integer|min:1',
            'max_uses' => 'nullable|integer|min:0',
            'active' => 'boolean',
        ]);

        $data['active'] = $request->boolean('active');
        $data['used_count'] = 0;

        Coupon::create($data);

        return redirect()->route('admin.coupons.index')->with('success', '✅ Coupon créé avec succès.');
    }

    /** ===============================================
     * 🔹 Formulaire d’édition
     * =============================================== */
    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    /** ===============================================
     * 🔹 Mise à jour du coupon
     * =============================================== */
    public function update(Request $request, Coupon $coupon)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'discount_type' => 'required|in:percent,amount',
            'discount_value' => ['required','numeric','min:0.01','max:999999.99', function ($attribute, $value, $fail) use ($request) {
                if ($request->input('discount_type') === 'percent' && $value > 100) $fail('Remise maximale : 100 %.');
            }],
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'usage_limit' => 'nullable|integer|min:1',
            'max_uses' => 'nullable|integer|min:0',
            'active' => 'boolean',
        ]);

        $data['active'] = $request->boolean('active');
        $coupon->update($data);

        return redirect()->route('admin.coupons.index')->with('success', '✅ Coupon mis à jour avec succès.');
    }

    /** ===============================================
     * 🔹 Suppression du coupon
     * =============================================== */
    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return back()->with('success', '🗑️ Coupon supprimé avec succès.');
    }

    /* ============================================================
       🔁 LOGIQUE : Désactivation automatique des coupons expirés
    ============================================================ */
    private function updateExpiredCoupons(): void
    {
        $now = Carbon::now();

        Coupon::where('active', true)
            ->where(function ($q) use ($now) {
                $q->where(function ($sub) use ($now) {
                    // Si la date de fin est passée
                    $sub->whereNotNull('ends_at')
                        ->where('ends_at', '<', $now);
                })
                ->orWhere(function ($sub) {
                    // Si la limite d’utilisation est atteinte
                    $sub->whereNotNull('usage_limit')
                        ->whereColumn('used_count', '>=', 'usage_limit');
                });
            })
            ->update(['active' => false]);
    }

    /* ============================================================
       🔁 (Optionnel) Marquer un coupon comme utilisé
       👉 À appeler quand un client utilise un coupon
    ============================================================ */
    public static function markAsUsed(Coupon $coupon): void
    {
        if (!$coupon->active) return;

        $coupon->increment('used_count');

        if (!is_null($coupon->usage_limit) && $coupon->used_count >= $coupon->usage_limit) {
            $coupon->update(['active' => false]);
        }

        if (!is_null($coupon->ends_at) && $coupon->ends_at < now()) {
            $coupon->update(['active' => false]);
        }
    }
}
