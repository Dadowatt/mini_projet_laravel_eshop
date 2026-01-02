@extends('layouts.app')
@section('content')
<form method="post" action="{{ route('produits.store') }}" enctype="multipart/form-data"
 class="form-control w-50 bg-primary text-light mx-auto p-2">
    @csrf
    <div class="mb-3">
      <label for="image">image:</label>
      <input type="file" name="image" class="form-control">
    </div>
    <div class="mb-3">
  <label for="nom" class="form-label">nom</label>
  <input type="text" name="nom" class="form-control" required>
</div>
    <div class="mb-3">
  <label for="prix" class="form-label">prix</label>
  <input type="number" name="prix" class="form-control" required>
</div>
<div class="mb-3">
  <label for="description" class="form-label">description</label>
  <textarea name="description" class="form-control w-100" rows="3"></textarea>
</div>
<div class="mb-3">
  <label for="quantité" class="form-label">quantité</label>
  <input type="number" name="quantité" class="form-control" required>
</div>
<div class="mb-3">
    <select name="categorie_id" class="form-select" required>
    <option value="">--choisir une catégorie--</option>
    @foreach ($categories as $cat)
    <option value="{{ $cat->id }}">
        {{ $cat->nom }}
    </option>
    @endforeach
</select>
</div>
<div class="mb-3 text-center">
    <button type="submit" class="btn btn-light text-dark fw-bold">Ajouter</button>
</div>
</form>
@endsection