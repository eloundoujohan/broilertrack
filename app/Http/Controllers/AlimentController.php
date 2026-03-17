<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aliment;

class AlimentController extends Controller
{
    public function index()
    {
        $aliments = Aliment::orderBy('nom')->paginate(10);
        return view('aliments.index', compact('aliments'));
    }

    public function create()
    {
        return view('aliments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'quantite' => 'required|numeric|min:0',
            'prix_unitaire' => 'required|numeric|min:0',
        ]);

        Aliment::create($request->all());

        return redirect()->route('aliments.index')->with('success', 'Aliment ajouté avec succès !');
    }

    public function edit(Aliment $aliment)
    {
        return view('aliments.edit', compact('aliment'));
    }

    public function update(Request $request, Aliment $aliment)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'quantite' => 'required|numeric|min:0',
            'prix_unitaire' => 'required|numeric|min:0',
        ]);

        $aliment->update($request->all());

        return redirect()->route('aliments.index')->with('success', 'Aliment modifié avec succès !');
    }

    public function destroy(Aliment $aliment)
    {
        $aliment->delete();
        return redirect()->route('aliments.index')->with('success', 'Aliment supprimé avec succès !');
    }
}