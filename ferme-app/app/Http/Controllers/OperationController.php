<?php

namespace App\Http\Controllers;

use App\Models\Operation;
use Illuminate\Http\Request;

class OperationController extends Controller
{
    public function index()
    {
        $operations = Operation::all();
        return view('operations.index', compact('operations'));
    }

    public function create()
    {
        return view('operations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date'
        ]);

        Operation::create($request->all());

        return redirect()->route('operations.index')
            ->with('success', 'Opération ajoutée avec succès.');
    }

    public function edit(Operation $operation)
    {
        return view('operations.edit', compact('operation'));
    }

    public function update(Request $request, Operation $operation)
    {
        $request->validate([
            'nom' => 'required',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date'
        ]);

        $operation->update($request->all());

        return redirect()->route('operations.index')
            ->with('success', 'Opération mise à jour.');
    }

    public function destroy(Operation $operation)
    {
        $operation->delete();

        return redirect()->route('operations.index')
            ->with('success', 'Opération supprimée.');
    }
}
