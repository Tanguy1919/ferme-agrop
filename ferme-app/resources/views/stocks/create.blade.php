@extends('layouts.app')

@section('content')
<h3>Ajouter un Stock</h3>

<form action="{{ route('stocks.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nom</label>
        <input name="nom" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Catégorie</label>
        <input name="categorie" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Quantité disponible</label>
        <input type="number" name="quantite_disponible" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Quantité limite</label>
        <input type="number" name="quantite_limite" class="form-control" required>
    </div>

    <button class="btn btn-success">Enregistrer</button>
</form>
@endsection
