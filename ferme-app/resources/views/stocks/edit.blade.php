@extends('layouts.app')

@section('content')
<h3>Modifier le Stock</h3>

<form action="{{ route('stocks.update', $stock->id) }}" method="POST">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Nom</label>
        <input name="nom" class="form-control" value="{{ $stock->nom }}" required>
    </div>

    <div class="mb-3">
        <label>Catégorie</label>
        <input name="categorie" class="form-control" value="{{ $stock->categorie }}" required>
    </div>

    <div class="mb-3">
        <label>Quantité disponible</label>
        <input type="number" name="quantite_disponible" class="form-control" value="{{ $stock->quantite_disponible }}" required>
    </div>

    <div class="mb-3">
        <label>Quantité limite</label>
        <input type="number" name="quantite_limite" class="form-control" value="{{ $stock->quantite_limite }}" required>
    </div>

    <button class="btn btn-success">Mettre à jour</button>
</form>
@endsection
