@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Modifier l'Aliment</h1>

<form action="{{ route('aliments.update', $aliment->id) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <label class="block">
        Nom :
        <input type="text" name="nom" value="{{ $aliment->nom }}" class="border px-2 py-1 rounded w-full" required>
    </label>

    <label class="block">
        Quantité (kg) :
        <input type="number" step="0.01" name="quantite" value="{{ $aliment->quantite }}" class="border px-2 py-1 rounded w-full" required>
    </label>

    <label class="block">
        Prix unitaire :
        <input type="number" step="0.01" name="prix_unitaire" value="{{ $aliment->prix_unitaire }}" class="border px-2 py-1 rounded w-full" required>
    </label>

    <div class="flex space-x-2">
        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Modifier</button>
        <a href="{{ route('aliments.index') }}" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Retour</a>
    </div>
</form>
@endsection