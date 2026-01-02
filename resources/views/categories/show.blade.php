@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-header">
    {{$categorie->id}}
  </div>
  <div class="card-body">
    <h5 class="card-title"><span>Nom: </span>{{$categorie->nom}}</h5>
    <p class="card-text"><span class="fw-bold">Description: </span>{{$categorie->description}}</p>
    <a href="{{ route('categories.index') }}" class="btn btn-primary">Retour</a>
  </div>
</div>
@endsection