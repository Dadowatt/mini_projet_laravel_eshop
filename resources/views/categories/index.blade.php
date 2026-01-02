@extends('layouts.app')
@section('content')
<a href="{{ route('categories.create') }}" class="btn btn-success mb-3">Ajouter</a>
<table class="table table-bordered table-hover">
  <thead class="table-dark">
     <tr>
      <th scope="col">nom</th>
      <th scope="col">description</th>
      <th scope="col">actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($categories as $cat)
    <tr>
        <td>{{ $cat->nom }}</td>
        <td>{{ $cat->description }}</td>
        <td>
            <a href="{{ route('categories.edit', $cat) }}" class="btn btn-warning"><i class="bi bi-pencil-square"></i></a>
            <a href="{{ route('categories.show', $cat) }}" class="btn btn-primary"><i class="bi bi-eye-fill"></i></a>
            <form method="post" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('voulez-vous vraiment supprimer ?')" class="d-inline">
                @csrf
                @method('delete')
                <button type="submit" class="btn btn-danger"><i class="bi bi-trash-fill"></i></button>
            </form>
        </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection