@extends('layouts.app')

@section('content')
<h3>Modifier l'Opération</h3>

<form action="{{ route('operations.update', $operation->id) }}" method="POST">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Nom</label>
        <input name="nom" class="form-control" value="{{ $operation->nom }}" required>
    </div>

    <div class="mb-3">
        <label>Date début</label>
        <input type="date" name="date_debut" class="form-control" value="{{ $operation->date_debut }}" required>
    </div>

    <div class="mb-3">
        <label>Date fin</label>
        <input type="date" name="date_fin" class="form-control" value="{{ $operation->date_fin }}">
    </div>

    <button class="btn btn-success">Mettre à jour</button>
</form>
@endsection
