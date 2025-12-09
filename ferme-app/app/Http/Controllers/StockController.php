<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use App\Models\Operation;
use Illuminate\Http\Request;
use App\Models\Stock;
class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::all();
        return view('stocks.index', compact('stocks'));
    }

    public function create()
    {
        return view('stocks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'categorie' => 'required',
            'quantite_disponible' => 'required|integer',
            'quantite_limite' => 'required|integer'
        ]);

        Stock::create($request->all());

        return redirect()->route('stocks.index')
            ->with('success', 'Stock ajouté avec succès');
    }

    public function edit(Stock $stock)
    {
        return view('stocks.edit', compact('stock'));
    }

    public function update(Request $request, Stock $stock)
    {
        $request->validate([
            'nom' => 'required',
            'categorie' => 'required',
            'quantite_disponible' => 'required|integer',
            'quantite_limite' => 'required|integer'
        ]);

        $stock->update($request->all());

        return redirect()->route('stocks.index')
            ->with('success', 'Stock mis à jour');
    }

    public function destroy(Stock $stock)
    {
        $stock->delete();

        return redirect()->route('stocks.index')
            ->with('success', 'Stock supprimé');
    }
}
