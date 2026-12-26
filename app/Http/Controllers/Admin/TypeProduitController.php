<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TypeProduit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TypeProduitController extends Controller
{
    public function index()
    {
        $types = TypeProduit::orderBy('nom')->paginate(15);
        return view('admin.types.index', compact('types'));
    }

    public function create()
    {
        return view('admin.types.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => ['required','string','max:255','unique:types,nom'],
        ]);
        $data['slug'] = Str::slug($data['nom']);

        TypeProduit::create($data);
        return redirect()->route('admin.types.index')->with('success','Type créé.');
    }

    public function edit(TypeProduit $type)
    {
        return view('admin.types.edit', compact('type'));
    }

    public function update(Request $request, TypeProduit $type)
    {
        $data = $request->validate([
            'nom' => ['required','string','max:255','unique:types,nom,'.$type->id],
        ]);
        $data['slug'] = Str::slug($data['nom']);

        $type->update($data);
        return redirect()->route('admin.types.index')->with('success','Type mis à jour.');
    }

    public function destroy(TypeProduit $type)
    {
        $type->delete();
        return back()->with('success','Type supprimé.');
    }
}
