@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Liste des Aliments</h1>

<div class="mb-4 flex space-x-2">
    <a href="{{ route('aliments.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Ajouter un aliment</a>
</div>

<table class="min-w-full bg-white border rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">Nom</th>
            <th class="px-4 py-2 border">Quantité (kg)</th>
            <th class="px-4 py-2 border">Prix unitaire</th>
            <th class="px-4 py-2 border">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($aliments as $aliment)
        <tr class="hover:bg-gray-100">
            <td class="px-4 py-2 border">{{ $aliment->id }}</td>
            <td class="px-4 py-2 border">{{ $aliment->nom }}</td>
            <td class="px-4 py-2 border">{{ $aliment->quantite }}</td>
            <td class="px-4 py-2 border">{{ $aliment->prix_unitaire }}</td>
            <td class="px-4 py-2 border flex space-x-1">
                <a href="{{ route('aliments.edit', $aliment->id) }}" class="text-yellow-500 hover:underline">Modifier</a>
                <form action="{{ route('aliments.destroy', $aliment->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Supprimer cet aliment ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="px-4 py-2 border text-center">Aucun aliment trouvé.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4">
    {{ $aliments->links() }}
</div>
@endsection