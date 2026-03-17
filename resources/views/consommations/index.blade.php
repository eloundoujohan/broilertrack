@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Liste des Consommations</h1>

<div class="mb-4">
    <a href="{{ route('consommations.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        Ajouter une Consommation
    </a>
</div>

<table class="table-auto w-full border border-collapse">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-4 py-2">Lot</th>
            <th class="border px-4 py-2">Aliment</th>
            <th class="border px-4 py-2">Quantité</th>
            <th class="border px-4 py-2">Prix unitaire (FCFA)</th>
            <th class="border px-4 py-2">Date</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($consommations as $consommation)
            <tr>
                <td class="border px-4 py-2">{{ $consommation->lot->nom }}</td>
                <td class="border px-4 py-2">{{ $consommation->aliment->nom }}</td>
                <td class="border px-4 py-2">{{ $consommation->quantite }}</td>
                <td class="border px-4 py-2">{{ $consommation->prix_unitaire }}</td>
                <td class="border px-4 py-2">{{ $consommation->date->format('Y-m-d') }}</td>
                <td class="border px-4 py-2">
                    <a href="{{ route('consommations.edit', $consommation->id) }}" class="text-yellow-600 hover:underline">Modifier</a>
                    <form action="{{ route('consommations.destroy', $consommation->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline ml-2">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-4">
    {{ $consommations->links() }}
</div>
@endsection