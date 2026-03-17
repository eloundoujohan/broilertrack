<?php

namespace App\Http\Controllers;

use App\Models\Lot;
use App\Models\Vente;
use Illuminate\Http\Request;

class VenteController extends Controller
{
    // Affiche le formulaire d'ajout de vente
    public function create()
    {
        $lots = Lot::all();
        return view('ventes.create', compact('lots'));
    }

    // Enregistre une vente
    public function store(Request $request)
    {
        $request->validate([
            'id_lot' => 'required|exists:lots,id',
            'nombre_poulets_vendus' => 'required|integer|min:1',
            'date_vente' => 'required|date',
            'poids_reel' => 'nullable|numeric|min:0',
            'prix_unitaire' => 'required|numeric|min:0',
        ]);

        $nombre = $request->nombre_poulets_vendus;
        $poids = $request->poids_reel ?? 0;
        $prixUnitaire = $request->prix_unitaire;

        // Calcul du prix total réel
        $prixTotal = $nombre * $prixUnitaire;

        // Calcul du prix conseillé selon la grille par poids
        $prixConseille = $this->calculPrixConseille($poids, $nombre);

        // Création de la vente
        Vente::create([
            'id_lot' => $request->id_lot,
            'nombre_poulets_vendus' => $nombre,
            'date_vente' => $request->date_vente,
            'poids_reel' => $poids,
            'prix_unitaire' => $prixUnitaire,
            'prix_total' => $prixTotal,
            'prix_conseille' => $prixConseille,
        ]);

        return redirect()->route('ventes.create')->with('success', 'Vente ajoutée avec succès !');
    }

    // Fonction pour calculer le prix conseillé selon le poids
    private function calculPrixConseille(float $poids, int $nombre): int
    {
        if ($poids < 1.2) return 1200 * $nombre;
        if ($poids < 1.5) return 1600 * $nombre;
        if ($poids < 2.0) return 2000 * $nombre;
        if ($poids < 2.2) return 3000 * $nombre;
        if ($poids < 2.5) return 4000 * $nombre;
        if ($poids < 2.8) return 5000 * $nombre;
        if ($poids < 3.0) return 5500 * $nombre;
        if ($poids < 3.5) return 6500 * $nombre;
        if ($poids < 4.0) return 7000 * $nombre;
        if ($poids < 4.5) return 8000 * $nombre;
        return 11000 * $nombre; // max poulet ~5 kg
    }

    // Affiche l'historique des ventes
    public function index()
    {
        $ventes = Vente::with('lot')->orderBy('date_vente', 'desc')->get();
        return view('ventes.index', compact('ventes'));
    }
}