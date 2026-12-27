<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::orderBy('nom')->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $categorie = new Categorie();
        return view('admin.categories.create', compact('categorie'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'         => ['required','string','max:120','unique:categories,nom'],
            'description' => ['nullable','string'],
        ]);
        $data['slug'] = Str::slug($data['nom']);

        Categorie::create($data);
        return redirect()->route('admin.categories.index')->with('success','Catégorie créée.');
    }

    public function edit(Categorie $categorie)
    {
        return view('admin.categories.edit', ['categorie' => $categorie]);
    }

    public function update(Request $request, Categorie $categorie)
    {
        $data = $request->validate([
            'nom'         => ['required','string','max:120','unique:categories,nom,'.$categorie->id],
            'description' => ['nullable','string'],
        ]);
        $data['slug'] = Str::slug($data['nom']);

        $categorie->update($data);
        return redirect()->route('admin.categories.index')->with('success','Catégorie mise à jour.');
    }

    public function destroy(Categorie $categorie)
    {
        // optionnel: empêcher suppression si produits liés
        if ($categorie->produits()->exists()) {
            return back()->with('error','Catégorie utilisée par des produits.');
        }

        $categorie->delete();
        return back()->with('success','Catégorie supprimée.');
    }
}
