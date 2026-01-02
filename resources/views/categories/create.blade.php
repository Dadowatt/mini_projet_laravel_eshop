@extends('layouts.app')
@section('content')
<form method="post" action="{{ route('categories.store') }}" class="form-control w-50 bg-primary text-light mx-auto p-2">
    @csrf
    <div class="mb-3">
  <label for="nom" class="form-label">nom</label>
  <input type="text" name="nom" class="form-control" required>
</div>
<div class="mb-3">
  <label for="description" class="form-label">description</label>
  <textarea name="description" class="form-control w-100" rows="3"></textarea>
</div>
<div class="mb-3 text-center">
    <button type="submit" class="btn btn-light text-dark fw-bold">Ajouter</button>
</div>
</form>
@endsection