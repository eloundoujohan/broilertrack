@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">

    <h1 class="text-3xl font-bold mb-4">Liste des Lots</h1>

    <!-- Total des lots -->
    <div class="mb-4 text-lg font-semibold">
        Total des lots : {{ $totalLots ?? 0 }}
    </div>

    <!-- Bouton ajouter lot -->
    <div class="mb-4 flex space-x-2">
        <a href="{{ route('lots.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Ajouter un lot
        </a>
    </div>

    <!-- Filtre -->
    <form action="{{ route('lots.index') }}" method="GET" class="mb-4 flex space-x-2">
        <input type="text" name="nom" placeholder="Nom" value="{{ request('nom') }}" class="border px-2 py-1 rounded">
        <input type="text" name="race" placeholder="Race" value="{{ request('race') }}" class="border px-2 py-1 rounded">

        <button type="submit" class="bg-blue-500 text-white px-4 py-1 rounded hover:bg-blue-600">Filtrer</button>
        <a href="{{ route('lots.index') }}" class="bg-orange-500 text-white px-4 py-1 rounded hover:bg-orange-600">Réinitialiser</a>
    </form>

    <!-- Tableau des lots -->
    <table class="min-w-full bg-white border rounded shadow">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-4 py-2 border">ID</th>
                <th class="px-4 py-2 border">Nom</th>
                <th class="px-4 py-2 border">Race</th>
                <th class="px-4 py-2 border">Nombre</th>
                <th class="px-4 py-2 border">Poids moyen</th>
                <th class="px-4 py-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($lots as $lot)
                <tr class="hover:bg-gray-100">
                    <td class="px-4 py-2 border">{{ $lot->id }}</td>
                    <td class="px-4 py-2 border">{{ $lot->nom }}</td>
                    <td class="px-4 py-2 border">{{ $lot->race }}</td>
                    <td class="px-4 py-2 border">{{ $lot->nombre }}</td>
                    <td class="px-4 py-2 border">{{ $lot->poids_moyen ?? '-' }}</td>
                    <td class="px-4 py-2 border flex space-x-1">
                        <a href="{{ route('lots.show', $lot->id) }}" class="text-blue-500 hover:underline">Voir</a>
                        <a href="{{ route('lots.edit', $lot->id) }}" class="text-yellow-500 hover:underline">Modifier</a>
                        <form action="{{ route('lots.destroy', $lot->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Supprimer ce lot ?')">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-2 border text-center">Aucun lot trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $lots->links() }}
    </div>

</div>
@endsection