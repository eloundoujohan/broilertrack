<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lot extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 
        'race', 
        'nombre', 
        'poids_moyen',
        'poids_initial',
        'prix_unitaire',
        'age_initial',
        'duree_vente',
        'date_arrivee'
    ];

    // ---------------------------
    // Relations
    // ---------------------------
    public function consommations()
    {
        return $this->hasMany(Consommation::class);
    }

    public function vaccinations()
    {
        return $this->hasMany(Vaccination::class);
    }

    public function mortalites()
    {
        return $this->hasMany(Mortalite::class);
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class, 'id_lot', 'id');
    }

    public function depenses()
    {
        return $this->hasMany(Depense::class);
    }

    // ---------------------------
    // Méthodes de calcul
    // ---------------------------

    /**
     * Poids réel moyen du lot (en g)
     */
    public function poidsReel()
    {
        if ($this->consommations()->count()) {
            return $this->consommations()->avg('poids_mesure');
        }

        // Sinon estimation via courbe de croissance
        return $this->poids_initial + ($this->age_initial * $this->gain_journalier());
    }

    /**
     * Gain journalier théorique (en g/jour)
     */
    public function gain_journalier()
    {
        return 50; // Ajustable selon la race
    }

    /**
     * Prix de revient minimum (FCFA/kg)
     */
    public function prixRevientMin()
    {
        $depenses_total = $this->depenses()->sum('montant') + ($this->nombre * $this->prix_unitaire);
        $poids_total_kg = ($this->nombre * $this->poidsReel()) / 1000; 
        return $poids_total_kg ? round($depenses_total / $poids_total_kg, 2) : 0;
    }

    /**
     * Prix conseillé avec marge (par défaut 20%)
     */
    public function prixVenteConseille($marge = 0.2)
    {
        $prix = $this->prixRevientMin() * (1 + $marge);
        return ceil($prix / 100) * 100; // Arrondi au 100 FCFA
    }

    /**
     * Totaux ventes
     */
    public function totalVentes()
    {
        return $this->ventes()->sum('prix_total');
    }

    public function nombrePouletsVendus()
    {
        return $this->ventes()->sum('nombre_poulets_vendus');
    }

    public function poidsTotalVentes()
    {
        return $this->ventes()->sum('poids_reel');
    }
}