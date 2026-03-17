<?php

namespace App\Http\Controllers;

use App\Models\Vaccination;
use App\Models\Lot;
use App\Models\Vaccin;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class VaccinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Vaccination::with(['lot', 'vaccin']);

        if ($request->filled('lot_id')) {
            $query->where('lot_id', $request->lot_id);
        }
        if ($request->filled('vaccin_id')) {
            $query->where('vaccin_id', $request->vaccin_id);
        }
        if ($request->filled('date_vaccination')) {
            $query->where('date_vaccination', $request->date_vaccination);
        }

        $vaccinations = $query->orderBy('date_vaccination', 'desc')->paginate(10);

        // Totaux pour la vue
        $lots = Lot::all();
        $vaccins = Vaccin::all();
        $totalVaccinations = Vaccination::count();

        return view('vaccinations.index', compact('vaccinations', 'lots', 'vaccins', 'totalVaccinations'));
    }

    public function create()
    {
        $lots = Lot::all();
        $vaccins = Vaccin::all();
        return view('vaccinations.create', compact('lots', 'vaccins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lot_id' => 'required|exists:lots,id',
            'vaccin_id' => 'required|exists:vaccins,id',
            'date_vaccination' => 'required|date',
            'dose' => 'required|string|max:255',
            'unite' => 'required|string|max:50',
        ]);

        Vaccination::create($request->all());

        return redirect()->route('vaccinations.index')->with('success', 'Vaccination ajoutée.');
    }

    public function show(Vaccination $vaccination)
    {
        return view('vaccinations.show', compact('vaccination'));
    }

    public function edit(Vaccination $vaccination)
    {
        $lots = Lot::all();
        $vaccins = Vaccin::all();
        return view('vaccinations.edit', compact('vaccination', 'lots', 'vaccins'));
    }

    public function update(Request $request, Vaccination $vaccination)
    {
        $request->validate([
            'lot_id' => 'required|exists:lots,id',
            'vaccin_id' => 'required|exists:vaccins,id',
            'date_vaccination' => 'required|date',
            'dose' => 'required|string|max:255',
            'unite' => 'required|string|max:50',
        ]);

        $vaccination->update($request->all());

        return redirect()->route('vaccinations.index')->with('success', 'Vaccination modifiée.');
    }

    public function destroy(Vaccination $vaccination)
    {
        $vaccination->delete();
        return redirect()->route('vaccinations.index')->with('success', 'Vaccination supprimée.');
    }

    public function exportCsv()
    {
        $vaccinations = Vaccination::with(['lot', 'vaccin'])->get();
        $filename = "vaccinations.csv";
        $handle = fopen($filename, 'w+');
        fputcsv($handle, ['ID', 'Lot', 'Vaccin', 'Date', 'Dose', 'Unité']);

        foreach ($vaccinations as $v) {
            fputcsv($handle, [
                $v->id,
                $v->lot->nom,
                $v->vaccin->nom,
                $v->date_vaccination,
                $v->dose,
                $v->unite
            ]);
        }

        fclose($handle);
        return response()->download($filename)->deleteFileAfterSend(true);
    }

    public function exportPdf()
    {
        $vaccinations = Vaccination::with(['lot', 'vaccin'])->get();
        $pdf = Pdf::loadView('vaccinations.pdf', compact('vaccinations'));
        return $pdf->download('vaccinations.pdf');
    }
}