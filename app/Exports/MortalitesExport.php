<?php

namespace App\Exports;

use App\Models\Mortalite;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MortalitesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Mortalite::with('lot')->get()->map(function($m) {
            return [
                'ID' => $m->id,
                'Lot' => $m->lot->nom,
                'Nombre de morts' => $m->nombre,
                'Date' => $m->date,
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'Lot', 'Nombre de morts', 'Date'];
    }
}