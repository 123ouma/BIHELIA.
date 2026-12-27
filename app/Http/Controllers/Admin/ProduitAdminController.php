<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\TypeProduit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProduitAdminController extends Controller
{
    /** Liste avec filtres admin */
    public function index(Request $request)
    {
        $q = Produit::query()->with(['category', 'type', 'promotions']);

        // Filtres
        if ($search = $request->string('q')->toString()) {
            $q->where(function ($qq) use ($search) {
                $qq->where('nom', 'like', "%{$search}%")
                   ->orWhere('description', 'like', "%{$search}%");
            });
        }
        if ($request->filled('categorie_id')) {
            $q->where('categorie_id', (int) $request->categorie_id);
        }
        if ($request->filled('type_id')) {
            $q->where('type_id', (int) $request->type_id);
        }
        if ($request->filled('disponible')) {
            $q->where('disponible', (int) $request->disponible === 1);
        }

        // Tri
        $tri = $request->get('tri');
        match ($tri) {
            'nom_asc'   => $q->orderBy('nom', 'asc'),
            'nom_desc'  => $q->orderBy('nom', 'desc'),
            'prix_asc'  => $q->orderBy('prix', 'asc'),
            'prix_desc' => $q->orderBy('prix', 'desc'),
            default     => $q->latest(),
        };

        $produits   = $q->paginate(15)->appends(request()->query());
        $categories = Categorie::orderBy('nom')->get(['id','nom']);
        $types      = TypeProduit::orderBy('nom')->get(['id','nom']);

        $countAll   = Produit::count();
        $countStock = Produit::where('disponible', true)->count();

        return view('admin.produits.index', compact(
            'produits','categories','types','countAll','countStock','tri'
        ));
    }

    public function create()
    {
        $categories = Categorie::orderBy('nom')->get();
        $types      = TypeProduit::orderBy('nom')->get();
        return view('admin.produits.create', compact('categories','types'));
    }

    public function edit(Produit $produit)
    {
        $categories = Categorie::orderBy('nom')->get();
        $types      = TypeProduit::orderBy('nom')->get();
        return view('admin.produits.edit', compact('produit','categories','types'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'          => ['required','string','max:255'],
            'type'         => ['nullable','string','max:100'],
            'type_id'      => ['nullable','exists:types,id'],
            'categorie_id' => ['nullable','exists:categories,id'],
            'prix'         => ['required','numeric','min:0','max:999999.99'],
            'prix_promo'   => ['nullable','numeric','min:0','lte:prix'],
            'description'  => ['nullable','string'],
            'stock'        => ['required','integer','min:0','max:1000000'],
            'ingredients'  => ['nullable','string'],
            'conseils'     => ['nullable','string'],
            'disponible'   => ['sometimes','boolean'],
            'is_populaire' => ['sometimes','boolean'],
            'is_nouveau'   => ['sometimes','boolean'],
            'is_promo'     => ['sometimes','boolean'],
            'images'       => ['nullable','array'],
            'images.*'     => ['image','max:4096'],
        ]);

        // booleans
        foreach (['disponible','is_populaire','is_nouveau','is_promo'] as $b) {
            $data[$b] = $request->boolean($b);
        }

        // si type_id présent, remplir aussi champ texte "type" (compat)
        if (!empty($data['type_id'])) {
            if ($t = TypeProduit::find($data['type_id'])) {
                $data['type'] = $t->nom;
            }
        }

        $data['description'] = $data['description'] ?? '';
        $data['type'] = $data['type'] ?? 'Autre';

        // upload images
        if ($request->hasFile('images')) {
            $files = [];
            foreach ($request->file('images') as $img) {
                $name = Str::uuid().'.'.$img->getClientOriginalExtension();
                $img->storeAs('public/produits', $name);
                $files[] = $name;
            }
            $data['images'] = $files; // cast array en DB
        }

        Produit::create($data);

        return redirect()->route('admin.produits.index')
            ->with('success', 'Produit créé avec succès.');
    }

    public function update(Request $request, Produit $produit)
    {
        $data = $request->validate([
            'nom'          => ['required','string','max:255'],
            'type'         => ['nullable','string','max:100'],
            'type_id'      => ['nullable','exists:types,id'],
            'categorie_id' => ['nullable','exists:categories,id'],
            'prix'         => ['required','numeric','min:0','max:999999.99'],
            'prix_promo'   => ['nullable','numeric','min:0','lte:prix'],
            'description'  => ['nullable','string'],
            'stock'        => ['required','integer','min:0','max:1000000'],
            'ingredients'  => ['nullable','string'],
            'conseils'     => ['nullable','string'],
            'disponible'   => ['sometimes','boolean'],
            'is_populaire' => ['sometimes','boolean'],
            'is_nouveau'   => ['sometimes','boolean'],
            'is_promo'     => ['sometimes','boolean'],
            'images'       => ['nullable','array'],
            'images.*'     => ['image','max:4096'],
        ]);

        foreach (['disponible','is_populaire','is_nouveau','is_promo'] as $b) {
            $data[$b] = $request->boolean($b);
        }

        if (!empty($data['type_id'])) {
            if ($t = TypeProduit::find($data['type_id'])) {
                $data['type'] = $t->nom;
            }
        }

        $data['description'] = $data['description'] ?? '';
        $data['type'] = $data['type'] ?? 'Autre';

        // nouvelles images => remplacer l’ensemble
        if ($request->hasFile('images')) {
            $files = [];
            foreach ($request->file('images') as $img) {
                $name = Str::uuid().'.'.$img->getClientOriginalExtension();
                $img->storeAs('public/produits', $name);
                $files[] = $name;
            }
            $data['images'] = $files;
        }

        $produit->update($data);

        return redirect()->route('admin.produits.index')
            ->with('success', 'Produit modifié avec succès.');
    }

    public function destroy(Produit $produit)
    {
        // Optionnel : supprimer fichiers images
        // foreach ((array) $produit->images as $old) {
        //     Storage::delete('public/produits/'.$old);
        // }

        $produit->delete();
        return back()->with('success', 'Produit supprimé.');
    }
}
