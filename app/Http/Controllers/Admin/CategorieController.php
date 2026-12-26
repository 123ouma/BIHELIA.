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
           
        ]);
        $data['slug'] = Str::slug($data['nom']);

        Categorie::create($data);
        return redirect()->route('admin.categories.index')->with('success','Catégorie créée.');
    }

    public function edit(Categorie $category) // (paramètre = {category})
    {
        return view('admin.categories.edit', ['categorie' => $category]);
    }

    public function update(Request $request, Categorie $category)
    {
        $data = $request->validate([
            'nom'         => ['required','string','max:120','unique:categories,nom,'.$category->id],
            'description' => ['nullable','string'],
        ]);
        $data['slug'] = Str::slug($data['nom']);

        $category->update($data);
        return redirect()->route('admin.categories.index')->with('success','Catégorie mise à jour.');
    }

    public function destroy(Categorie $category)
    {
        // optionnel: empêcher suppression si produits liés
        if ($category->produits()->exists()) {
            return back()->with('error','Catégorie utilisée par des produits.');
        }

        $category->delete();
        return back()->with('success','Catégorie supprimée.');
    }
}
