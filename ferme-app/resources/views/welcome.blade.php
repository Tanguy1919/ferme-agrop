@extends('layouts.app')

@section('content')
<h2 class="text-center mb-4">Gestion de la Ferme</h2>

<div class="row">
    <div class="col-md-4">
        <a href="/personnels" class="btn btn-vert w-100 p-4">
            <i class="bi bi-people-fill"></i> Gestion du Personnel
        </a>
    </div>

    <div class="col-md-4">
        <a href="/stocks" class="btn btn-vert w-100 p-4">
            <i class="bi bi-box-seam"></i> Gestion du Stock
        </a>
    </div>

    <div class="col-md-4">
        <a href="/operations" class="btn btn-vert w-100 p-4">
            <i class="bi bi-gear-fill"></i> Gestion des Opérations
        </a>
    </div>
</div>
@endsection
