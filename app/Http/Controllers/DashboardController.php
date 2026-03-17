<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lot;
use App\Models\Mortalite;
use App\Models\Vaccination;
use App\Models\Consommation;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Affiche le dashboard principal
     */
    public function index()
    {
        $lots = Lot::with(['depenses', 'consommations', 'mortalites', 'ventes'])->get();

        // Totaux
        $totalLots = $lots->count();
        $totalMortalites = Mortalite::sum('nombre');
        $totalVaccinations = Vaccination::count();
        $totalConsommations = Consommation::count();

        // Préparation du bilan de fin de cycle
        $bilansCycles = [];

        foreach ($lots as $lot) {
            $lot->total_depenses = $lot->depenses->sum('montant');
            $lot->total_morts = $lot->mortalites->sum('nombre');
            $lot->poulets_vivants = $lot->nombre - $lot->total_morts;
            $lot->revenus = $lot->totalVentes();
            $lot->benefice = $lot->revenus - $lot->total_depenses;

            // Calcul du bilan de fin de cycle
            $bilansCycles[] = [
                'lot' => $lot->nom,
                'depart' => $lot->nombre,
                'morts' => $lot->total_morts,
                'vendus' => $lot->nombrePouletsVendus(),
                'depenses' => $lot->total_depenses,
                'revenus' => $lot->revenus,
                'benefice' => $lot->benefice,
                'taux_mortalite' => $lot->nombre > 0 ? round(($lot->total_morts / $lot->nombre) * 100, 2) : 0,
            ];
        }

        // Alertes mortalité
        $alertMortalite = Mortalite::with('lot')
            ->where('nombre', '>', 5)
            ->orderBy('date_deces', 'desc')
            ->get();

        // Vaccinations à venir (7 jours)
        $today = Carbon::today();
        $nextWeek = $today->copy()->addDays(7);
        $vaccinationsProchaines = Vaccination::with('lot','vaccin')
            ->whereBetween('date_vaccination', [$today, $nextWeek])
            ->orderBy('date_vaccination')
            ->get();

        // Graphiques pour Chart.js (mortalité et vaccinations)
        $mortalitesGraph = Mortalite::selectRaw('DATE(date_deces) as date, SUM(nombre) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $vaccinationsGraph = Vaccination::selectRaw('DATE(date_vaccination) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('dashboard.index', compact(
            'lots',
            'totalLots',
            'totalMortalites',
            'totalVaccinations',
            'totalConsommations',
            'alertMortalite',
            'vaccinationsProchaines',
            'mortalitesGraph',
            'vaccinationsGraph',
            'bilansCycles'
        ));
    }
}