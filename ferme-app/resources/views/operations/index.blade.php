@extends('layouts.app')

@section('content')
<h3 class="mb-3">Liste des Opérations</h3>

<a href="{{ route('operations.create') }}" class="btn btn-success mb-3">
    <i class="bi bi-plus-circle"></i> Ajouter une opération
</a>

<table class="table table-bordered">
    <tr>
        <th>Nom</th>
        <th>Date début</th>
        <th>Date fin</th>
        <th>Actions</th>
    </tr>

    @foreach($operations as $op)
    <tr>
        <td>{{ $op->nom }}</td>
        <td>{{ $op->date_debut }}</td>
        <td>{{ $op->date_fin ?? '---' }}</td>
        <td>
            <a href="{{ route('operations.edit', $op->id) }}" class="btn btn-warning btn-sm">Modifier</a>

            <form action="{{ route('operations.destroy', $op->id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button onclick="return confirm('Supprimer cette opération ?')" class="btn btn-danger btn-sm">
                    Supprimer
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
