@extends('layouts.app')
@section('content')
<form method="post" action="{{ route('categories.update', $categorie) }}" class="form-control w-50 bg-primary text-light mx-auto p-2">
    @csrf
    @method('put')
    <div class="mb-3">
  <label for="nom" class="form-label">nom</label>
  <input type="text" name="nom" class="form-control" value="{{ old('nom', $categorie->nom) }}" required>
</div>
<div class="mb-3">
  <label for="description" class="form-label">description</label>
  <textarea name="description" class="form-control w-100" rows="3">{{ old('description', $categorie->description) }}</textarea>
</div>
<div class="mb-3 text-center">
    <button type="submit" class="btn btn-light text-dark fw-bold">Modifier</button>
</div>
</form>
@endsection