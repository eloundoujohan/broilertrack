@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">

    <h1 class="text-3xl font-bold mb-6">Historique des ventes</h1>

    <a href="{{ route('ventes.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 mb-4 inline-block">Ajouter une vente</a>

    <table class="w-full table-auto border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-200">
                <th class="border px-4 py-2">Lot</th>
                <th class="border px-4 py-2">Nombre</th>
                <th class="border px-4 py-2">Date</th>
                <th class="border px-4 py-2">Poids réel (kg)</th>
                <th class="border px-4 py-2">Prix unitaire (FCFA)</th>
                <th class="border px-4 py-2">Prix total (FCFA)</th>
                <th class="border px-4 py-2">Prix conseillé (FCFA)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ventes as $vente)
            <tr>
                <td class="border px-4 py-2">{{ $vente->lot->nom }} - {{ $vente->lot->race }}</td>
                <td class="border px-4 py-2">{{ $vente->nombre_poulets_vendus }}</td>
                <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($vente->date_vente)->format('d/m/Y') }}</td>
                <td class="border px-4 py-2">{{ $vente->poids_reel ?? '-' }}</td>
                <td class="border px-4 py-2">{{ number_format($vente->prix_unitaire, 0, '', ' ') }}</td>
                <td class="border px-4 py-2">{{ number_format($vente->prix_total, 0, '', ' ') }}</td>
                <td class="border px-4 py-2">{{ number_format($vente->prix_conseille, 0, '', ' ') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="border px-4 py-2 text-center">Aucune vente enregistrée</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection