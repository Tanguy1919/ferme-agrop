@extends('layouts.app')

@section('content')
<h3>Liste du personnel</h3>
<a href="{{ route('personnels.create') }}" class="btn btn-success mb-3">Ajouter</a>

<table class="table table-bordered">
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Spécialité</th>
        <th>Opération</th>
        <th>Actions</th>
    </tr>

    @foreach($personnels as $p)
    <tr>
        <td>{{ $p->nom }}</td>
        <td>{{ $p->prenom }}</td>
        <td>{{ $p->specialite }}</td>
        <td>{{ $p->operation?->nom ?? 'Aucune' }}</td>

        <td>
            <a href="{{ route('personnels.edit', $p->id) }}" class="btn btn-warning btn-sm">Modifier</a>

            <form action="{{ route('personnels.destroy', $p->id) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Supprimer ?')" class="btn btn-danger btn-sm">
                    Supprimer
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
