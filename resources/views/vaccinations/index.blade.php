@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Liste des Vaccinations</h1>

<div class="mb-4 flex space-x-2">
    <a href="{{ route('vaccinations.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Ajouter une vaccination</a>
</div>

<!-- Filtre -->
<form action="{{ route('vaccinations.index') }}" method="GET" class="mb-4 flex space-x-2">
    <select name="lot_id" class="border px-2 py-1 rounded">
        <option value="">-- Lot --</option>
        @foreach($lots as $lot)
            <option value="{{ $lot->id }}" {{ request('lot_id') == $lot->id ? 'selected' : '' }}>
                {{ $lot->nom }}
            </option>
        @endforeach
    </select>

    <select name="vaccin_id" class="border px-2 py-1 rounded">
        <option value="">-- Vaccin --</option>
        @foreach($vaccins as $vaccin)
            <option value="{{ $vaccin->id }}" {{ request('vaccin_id') == $vaccin->id ? 'selected' : '' }}>
                {{ $vaccin->nom }}
            </option>
        @endforeach
    </select>

    <input type="date" name="date_vaccination" value="{{ request('date_vaccination') }}" class="border px-2 py-1 rounded">

    <button type="submit" class="bg-blue-500 text-white px-4 py-1 rounded hover:bg-blue-600">Filtrer</button>
    <a href="{{ route('vaccinations.index') }}" class="bg-orange-500 text-white px-4 py-1 rounded hover:bg-orange-600">Réinitialiser</a>
</form>

<table class="min-w-full bg-white border rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">Lot</th>
            <th class="px-4 py-2 border">Vaccin</th>
            <th class="px-4 py-2 border">Date</th>
            <th class="px-4 py-2 border">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($vaccinations as $v)
        <tr class="hover:bg-gray-100">
            <td class="px-4 py-2 border">{{ $v->id }}</td>
            <td class="px-4 py-2 border">{{ $v->lot->nom }}</td>
            <td class="px-4 py-2 border">{{ $v->vaccin->nom }}</td>
            <td class="px-4 py-2 border">{{ $v->date_vaccination }}</td>
            <td class="px-4 py-2 border flex space-x-1">
                <a href="{{ route('vaccinations.show', $v->id) }}" class="text-blue-500 hover:underline">Voir</a>
                <a href="{{ route('vaccinations.edit', $v->id) }}" class="text-yellow-500 hover:underline">Modifier</a>
                <form action="{{ route('vaccinations.destroy', $v->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Supprimer cette vaccination ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="px-4 py-2 border text-center">Aucune vaccination trouvée.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4">
    {{ $vaccinations->links() }}
</div>
@endsection