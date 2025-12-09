@extends('layouts.app')

@section('content')
<h3 class="mb-3">Stocks</h3>

<a href="{{ route('stocks.create') }}" class="btn btn-success mb-3">
    <i class="bi bi-plus-circle"></i> Ajouter au stock
</a>

<table class="table table-bordered">
    <tr>
        <th>Nom</th>
        <th>Catégorie</th>
        <th>Quantité disponible</th>
        <th>Quantité limite</th>
        <th>Actions</th>
    </tr>

    @foreach($stocks as $s)
    <tr>
        <td>{{ $s->nom }}</td>
        <td>{{ $s->categorie }}</td>
        <td>{{ $s->quantite_disponible }}</td>
        <td>{{ $s->quantite_limite }}</td>

        <td>
            <a href="{{ route('stocks.edit', $s->id) }}" class="btn btn-warning btn-sm">Modifier</a>

            <form action="{{ route('stocks.destroy', $s->id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button onclick="return confirm('Supprimer ce stock ?')" class="btn btn-danger btn-sm">
                    Supprimer
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
