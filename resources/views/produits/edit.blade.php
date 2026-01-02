@extends('layouts.app')
@section('content')
<form method="post" action="{{ route('produits.update', $produit) }}" enctype="multipart/form-data"
 class="form-control w-50 bg-primary text-light mx-auto p-2">
    @csrf
    @method('put')
    <div class="mb-3">
      <label>image actuel:</label>
      <img src="{{ asset('storage/' . $produit->image) }}" alt="" width="100"> <br>
      
      <label for="image" class="form-label">nouvel image</label>
      <input type="file" name="image" class="form-control">
    </div>
    <div class="mb-3">
  <label for="nom" class="form-label">nom</label>
  <input type="text" value="{{ old('nom', $produit->nom) }}" name="nom" class="form-control" required>
</div>
    <div class="mb-3">
  <label for="prix" class="form-label">prix</label>
  <input type="number" value="{{ old('prix', $produit->prix) }}" name="prix" class="form-control" required>
</div>
<div class="mb-3">
  <label for="description" class="form-label">description</label>
  <textarea name="description" class="form-control w-100" rows="3">{{ old('description', $produit->description) }}</textarea>
</div>
<div class="mb-3">
  <label for="quantité" class="form-label">quantité</label>
  <input type="number" value="{{ old('quantité', $produit->quantité) }}" name="quantité" class="form-control" required>
</div>
<div class="mb-3">
    <select name="categorie_id" class="form-select" required>
    <option value="">--choisir une catégorie--</option>
    @foreach ($categories as $cat)
    <option value="{{ $cat->id }}" @selected(old('categorie_id', $produit->cat->id ?? '') == $cat->id)>
        {{ $cat->nom }}
    </option>
    @endforeach
</select>
</div>
<div class="mb-3 text-center">
    <button type="submit" class="btn btn-light text-dark fw-bold">Modifier</button>
</div>
</form>
@endsection