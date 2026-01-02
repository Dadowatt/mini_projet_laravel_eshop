@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-header">
    {{$produit->nom}}
  </div>
  <img src="{{ asset('storage/' . $produit->image) }}" class="card-img-top" alt="" height="300">
  <div class="card-body">
    <h5 class="card-title">{{$produit->prix}}</h5>
    <p class="card-text">{{$produit->description}}</p>
    <p class="card-text">{{$produit->categorie->nom}}</p>
    <a href="{{ route('produits.index') }}" class="btn btn-primary">retour</a>
    
  </div>
</div>
@endsection