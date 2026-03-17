<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consommation;
use App\Models\Lot;
use App\Models\Aliment;

class ConsommationController extends Controller
{
    // Liste des consommations
    public function index()
    {
        $consommations = Consommation::with('lot','aliment')
            ->orderBy('date','desc')
            ->paginate(10);

        return view('consommations.index', compact('consommations'));
    }

    // Formulaire création
    public function create()
    {
        $lots = Lot::all();
        $aliments = Aliment::whereIn('nom', ['démarrage','croissance','finition'])->get();

        return view('consommations.create', compact('lots','aliments'));
    }

    // Enregistrer nouvelle consommation
    public function store(Request $request)
    {
        $request->validate([
            'lot_id' => 'required|exists:lots,id',
            'aliment_id' => 'required|exists:aliments,id',
            'quantite' => 'required|numeric|min:0',
            'prix_unitaire' => 'required|numeric|min:0',
            'date' => 'required|date',
        ]);

        Consommation::create([
            'lot_id' => $request->lot_id,
            'aliment_id' => $request->aliment_id,
            'quantite' => $request->quantite,
            'prix_unitaire' => $request->prix_unitaire,
            'date' => $request->date,
        ]);

        return redirect()->route('consommations.index')
            ->with('success', 'Consommation ajoutée avec succès');
    }

    // Formulaire édition
    public function edit($id)
    {
        $consommation = Consommation::findOrFail($id);
        $lots = Lot::all();
        $aliments = Aliment::whereIn('nom', ['démarrage','croissance','finition'])->get();

        return view('consommations.edit', compact('consommation','lots','aliments'));
    }

    // Mise à jour
    public function update(Request $request, $id)
    {
        $request->validate([
            'lot_id' => 'required|exists:lots,id',
            'aliment_id' => 'required|exists:aliments,id',
            'quantite' => 'required|numeric|min:0',
            'prix_unitaire' => 'required|numeric|min:0',
            'date' => 'required|date',
        ]);

        $consommation = Consommation::findOrFail($id);
        $consommation->update([
            'lot_id' => $request->lot_id,
            'aliment_id' => $request->aliment_id,
            'quantite' => $request->quantite,
            'prix_unitaire' => $request->prix_unitaire,
            'date' => $request->date,
        ]);

        return redirect()->route('consommations.index')
            ->with('success', 'Consommation mise à jour avec succès');
    }

    // Supprimer
    public function destroy($id)
    {
        $consommation = Consommation::findOrFail($id);
        $consommation->delete();

        return redirect()->route('consommations.index')
            ->with('success', 'Consommation supprimée avec succès');
    }
}