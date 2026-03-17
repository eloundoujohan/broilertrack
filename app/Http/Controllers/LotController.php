<?php

namespace App\Http\Controllers;

use App\Models\Lot;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LotController extends Controller
{
    // Affichage de tous les lots avec recherche et total
    public function index(Request $request)
    {
        $query = Lot::query();

        if ($request->filled('nom')) {
            $query->where('nom', 'like', '%'.$request->nom.'%');
        }
        if ($request->filled('race')) {
            $query->where('race', 'like', '%'.$request->race.'%');
        }

        $lots = $query->orderBy('id', 'desc')->paginate(10);

        // Total pour le tableau de bord
        $totalLots = Lot::count();

        return view('lots.index', compact('lots', 'totalLots'));
    }

    public function create()
    {
        return view('lots.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'race' => 'required|string|max:255',
            'nombre' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0',
            'age_initial' => 'nullable|integer|min:0',
            'poids_initial' => 'nullable|numeric|min:0',
            'duree_vente' => 'required|integer|min:1',
            'date_arrivee' => 'nullable|date',
        ]);

        Lot::create($request->all());

        return redirect()->route('lots.index')->with('success', 'Lot créé avec succès.');
    }

    public function show(Lot $lot)
    {
        return view('lots.show', compact('lot'));
    }

    public function edit(Lot $lot)
    {
        return view('lots.edit', compact('lot'));
    }

    public function update(Request $request, Lot $lot)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'race' => 'required|string|max:255',
            'nombre' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0',
            'age_initial' => 'nullable|integer|min:0',
            'poids_initial' => 'nullable|numeric|min:0',
            'duree_vente' => 'required|integer|min:1',
            'date_arrivee' => 'nullable|date',
        ]);

        $lot->update($request->all());

        return redirect()->route('lots.index')->with('success', 'Lot mis à jour.');
    }

    public function destroy(Lot $lot)
    {
        $lot->delete();
        return redirect()->route('lots.index')->with('success', 'Lot supprimé.');
    }

    // Export CSV
    public function exportCsv()
    {
        $lots = Lot::all();
        $filename = "lots.csv";
        $handle = fopen($filename, 'w+');
        fputcsv($handle, [
            'ID', 'Nom', 'Race', 'Nombre', 'Prix unitaire', 'Âge initial', 'Poids initial', 'Durée de vente', 'Date d\'arrivée'
        ]);

        foreach ($lots as $lot) {
            fputcsv($handle, $lot->toArray());
        }

        fclose($handle);
        return response()->download($filename)->deleteFileAfterSend(true);
    }

    // Export PDF
    public function exportPdf()
    {
        $lots = Lot::all();
        $pdf = Pdf::loadView('lots.pdf', compact('lots'));
        return $pdf->download('lots.pdf');
    }
}