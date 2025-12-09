@extends('layouts.app')

@section('content')
<h3>Ajouter une Opération</h3>

<form action="{{ route('operations.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nom</label>
        <input name="nom" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Date début</label>
        <input type="date" name="date_debut" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Date fin</label>
        <input type="date" name="date_fin" class="form-control">
    </div>

    <button class="btn btn-success">Enregistrer</button>
</form>
@endsection
