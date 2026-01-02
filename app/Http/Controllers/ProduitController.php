<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Produit::with('categorie');
        $categories = Categorie::all();
        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' .$request->search. '%');

        }elseif($request->filled('categorie_id')){
            $query->where('categorie_id', $request->categorie_id);
        }
        $produits = $query->get();
        return view('produits.index', compact('produits', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $categories = Categorie::all();
        return view('produits.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validation = $request->validate([
            'image' => 'nullable|image|mimes:png,jpg,jpeg,gif,svg|max:2048',
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'quantité' => 'required|numeric|min:0',
            'categorie_id' => 'required|exists:categories,id',
        ]);
        if ($request->hasFile('image')) {
        $validation['image'] = $request->file('image')->store('produits', 'public');
    }
        Produit::create($validation);
        return redirect()->route('produits.index')->with('success', 'produit ajouté avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produit $produit)
    {
        return view('produits.show', compact('produit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produit $produit)
    {
        $categories = Categorie::all();
        return view('produits.edit', compact('produit', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produit $produit)
    {
        $validation = $request->validate([
            'image' => 'nullable|image|mimes:png,jpg,jpeg,gif,svg|max:2048',
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'quantité' => 'required|numeric|min:0',
            'categorie_id' => 'required|exists:categories,id',
        ]);
        if ($request->hasFile('image')) {
    if ($produit->image) {
        Storage::disk('public')->delete($produit->image);
    }
    $validation['image'] = $request->file('image')->store('produits', 'public');
}

        $produit->update($validation);
        return redirect()->route('produits.index')->with('success', 'produit modifié avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produit $produit)
    {
        if($produit->image){
            Storage::disk('public')->delete($produit->image);
        }
        $produit->delete();
        return redirect()->route('produits.index')->with('success', 'produit supprimé avec succès');
    }
}
