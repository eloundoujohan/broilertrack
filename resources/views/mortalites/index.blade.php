@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Liste des Mortalités</h1>

<div class="mb-4 flex space-x-2">
    <a href="{{ route('mortalites.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Ajouter</a>
</div>

<table class="min-w-full bg-white border rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">Lot</th>
            <th class="px-4 py-2 border">Date</th>
            <th class="px-4 py-2 border">Nombre</th>
            <th class="px-4 py-2 border">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($mortalites as $m)
        <tr class="hover:bg-gray-100">
            <td class="px-4 py-2 border">{{ $m->id }}</td>
            <td class="px-4 py-2 border">{{ $m->lot->nom }}</td>
            <td class="px-4 py-2 border">{{ $m->date_deces }}</td>
            <td class="px-4 py-2 border">{{ $m->nombre }}</td>
            <td class="px-4 py-2 border flex space-x-1">
                <a href="{{ route('mortalites.edit', $m->id) }}" class="text-yellow-500 hover:underline">Modifier</a>
                <form action="{{ route('mortalites.destroy', $m->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Supprimer cette mortalité ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="px-4 py-2 border text-center">Aucune mortalité enregistrée.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4">
    {{ $mortalites->links() }}
</div>
@endsection