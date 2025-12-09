@extends('layouts.app')

@section('content')
<h3>Ajouter un Personnel</h3>

<form action="{{ route('personnels.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nom</label>
        <input class="form-control" name="nom" required>
    </div>

    <div class="mb-3">
        <label>Prénom</label>
        <input class="form-control" name="prenom" required>
    </div>

    <div class="mb-3">
        <label>Spécialité</label>
        <input class="form-control" name="specialite" required>
    </div>

    <div class="mb-3">
        <label>Opération</label>
        <select name="operation_id" class="form-control">
            <option value="">Aucune</option>
            @foreach($operations as $op)
            <option value="{{ $op->id }}">{{ $op->nom }}</option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success">Valider</button>
</form>

@endsection

