<?php



namespace App\Http\Controllers;

use App\Models\Personnel;
use App\Models\Operation;
use Illuminate\Http\Request;


class PersonnelController extends Controller
{
    public function index()
    {
        $personnels = Personnel::with('operation')->get();
        return view('personnels.index', compact('personnels'));
    }

    public function create()
    {
        $operations = Operation::all();
        return view('personnels.create', compact('operations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'specialite' => 'required',
            'operation_id' => 'nullable|exists:operations,id'
        ]);

        Personnel::create($request->all());

        return redirect()->route('personnels.index')
            ->with('success','Personnel ajouté avec succès');
    }

    public function edit(Personnel $personnel)
    {
        $operations = Operation::all();
        return view('personnels.edit', compact('personnel','operations'));
    }

    public function update(Request $request, Personnel $personnel)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'specialite' => 'required',
        ]);

        $personnel->update($request->all());

        return redirect()->route('personnels.index')
            ->with('success','Mise à jour réussie');
    }

    public function destroy(Personnel $personnel)
    {
        $personnel->delete();

        return redirect()->route('personnels.index')
            ->with('success','Personnel supprimé');
    }
}
