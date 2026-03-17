<?php

namespace App\Http\Controllers;

use App\Models\Lot;
use App\Models\Vente;
use Illuminate\Http\Request;

class VenteController extends Controller
{
    // Formulaire d'ajout de vente
    public function create()
    {
        $lots = Lot::all();
        return view('ventes.create', compact('lots'));
    }

    // Enregistrement d'une vente
    public function store(Request $request)
    {
        $request->validate([
            'id_lot' => 'required|exists:lots,id',
            'nombre_poulets_vendus' => 'required|integer|min:1',
            'date_vente' => 'required|date',
            'poids_reel' => 'nullable|numeric|min:0',
            'prix_unitaire' => 'required|numeric|min:0',
        ]);

        $lot = Lot::find($request->id_lot);
        $nombre = $request->nombre_poulets_vendus;
        $poids = $request->poids_reel ?? 0;
        $prixUnitaire = $request->prix_unitaire;

        // Prix total réel
        $prixTotal = $nombre * $prixUnitaire;

        // Calcul du prix conseillé selon le poids ET le nombre de poulets
        if ($poids >= 3) {
            $prixConseille = 6000 * $nombre;
        } elseif ($poids >= 2.8) {
            $prixConseille = 5500 * $nombre;
        } else {
            $prixConseille = ceil(($lot->prix_unitaire * $nombre) * 1.05); // +5% sur le prix de revient
        }

        // Enregistrer la vente
        Vente::create([
            'id_lot' => $request->id_lot,
            'nombre_poulets_vendus' => $nombre,
            'date_vente' => $request->date_vente,
            'poids_reel' => $poids,
            'prix_unitaire' => $prixUnitaire,
            'prix_total' => $prixTotal,
            'prix_conseille' => $prixConseille,
        ]);

        return redirect()->route('ventes.index')->with('success', 'Vente ajoutée avec succès !');
    }

    // Historique des ventes
    public function index()
    {
        $ventes = Vente::with('lot')->orderBy('date_vente', 'desc')->get();
        return view('ventes.index', compact('ventes'));
    }
}