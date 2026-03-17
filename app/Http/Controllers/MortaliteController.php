<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mortalite;
use App\Models\Lot;
use Carbon\Carbon; // Pour gérer les dates

class MortaliteController extends Controller
{
    // Liste toutes les mortalités
    public function index(Request $request)
    {
        $query = Mortalite::query();

        if ($request->filled('lot_id')) {
            $query->where('lot_id', $request->lot_id);
        }

        // Tri par date de création décroissante
        $mortalites = $query->orderBy('created_at', 'desc')->paginate(10);

        $lots = Lot::all();

        return view('mortalites.index', compact('mortalites', 'lots'));
    }

    // Formulaire de création
    public function create()
    {
        $lots = Lot::all();
        return view('mortalites.create', compact('lots'));
    }

    // Stocke une nouvelle mortalité
    public function store(Request $request)
    {
        $request->validate([
            'lot_id' => 'required|exists:lots,id',
            'nombre' => 'required|integer|min:0',
        ]);

        Mortalite::create([
            'lot_id' => $request->lot_id,
            'nombre' => $request->nombre,
            'date_deces' => Carbon::now(), // On ajoute la date actuelle
        ]);

        return redirect()->route('mortalites.index')
            ->with('success', 'Mortalité ajoutée avec succès.');
    }

    // Affiche une mortalité
    public function show(Mortalite $mortalite)
    {
        return view('mortalites.show', compact('mortalite'));
    }

    // Formulaire d'édition
    public function edit(Mortalite $mortalite)
    {
        $lots = Lot::all();
        return view('mortalites.edit', compact('mortalite','lots'));
    }

    // Met à jour une mortalité
    public function update(Request $request, Mortalite $mortalite)
    {
        $request->validate([
            'lot_id' => 'required|exists:lots,id',
            'nombre' => 'required|integer|min:0',
        ]);

        $mortalite->update([
            'lot_id' => $request->lot_id,
            'nombre' => $request->nombre,
            'date_deces' => Carbon::now(), // On met à jour la date aussi si besoin
        ]);

        return redirect()->route('mortalites.index')
            ->with('success', 'Mortalité mise à jour.');
    }

    // Supprime une mortalité
    public function destroy(Mortalite $mortalite)
    {
        $mortalite->delete();

        return redirect()->route('mortalites.index')
            ->with('success', 'Mortalité supprimée.');
    }
}