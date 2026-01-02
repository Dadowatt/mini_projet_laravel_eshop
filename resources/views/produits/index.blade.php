@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
  <a href="{{ route('produits.create') }}" class="btn btn-success mb-3">Ajouter</a>
    <form action="{{ route('produits.index') }}" method="get">
      <select name="categorie_id" class="form-select" onchange="this.form.submit()">
    <option value="">--choisir une catégorie--</option>
    @foreach ($categories as $cat)
    <option value="{{ $cat->id }}" @selected(request('categorie_id') == $cat->id)>
        {{ $cat->nom }}
    </option>
    @endforeach
</select>
    </form>
</div>
<div class="row">
    @foreach ($produits as $prod)
    <div class="col">
        <div class="card" style="width: 18rem;">
  <img src="{{ asset('storage/' . $prod->image) }}" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title"><span class="fw-bold">nom: </span>{{ $prod->nom }}</h5>
    <h5 class="card-title"><span class="fw-bold">prix: </span>{{ $prod->prix }}</h5>
    <p class="card-text">{{ $prod->description }}</p>
    <h5 class="card-title"><span class="fw-bold">quantité: </span>
    @if ($prod->quantité >= 1)
    <span class="badge bg-success">disponible</span>
    @else
    <span class="badge bg-danger">indisponible</span>
    @endif
  </h5>
    <h5 class="card-title"><span>catégorie: </span>{{ $prod->categorie->nom }}</h5>
    <a href="{{ route('produits.show', $prod) }}" class="btn btn-sm btn-primary"><i class="bi bi-eye-fill"></i></a>
    <a href="{{ route('produits.edit', $prod) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i></a>
    <form method="post" action="{{ route('produits.destroy', $prod) }}" class="d-inline">
        @csrf
        @method('delete')
    <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i></button>
    </form>
  </div>
</div>
    </div>
    @endforeach
</div>
@endsection