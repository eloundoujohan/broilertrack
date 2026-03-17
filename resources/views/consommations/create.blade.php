@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Ajouter une Consommation</h1>

<form action="{{ route('consommations.store') }}" method="POST" class="space-y-4">
    @csrf

    <label class="block">
        Lot :
        <select name="lot_id" class="border px-2 py-1 rounded w-full text-black bg-white" required>
            @foreach($lots as $lot)
                <option value="{{ $lot->id }}">{{ $lot->nom }}</option>
            @endforeach
        </select>
    </label>

    <label class="block">
        Aliment :
        <select name="aliment_id" class="border px-2 py-1 rounded w-full text-black bg-white" required>
            @foreach($aliments as $aliment)
                <option value="{{ $aliment->id }}">{{ $aliment->nom }}</option>
            @endforeach
        </select>
    </label>

    <label class="block">
        Quantité :
        <input type="number" step="0.1" name="quantite" class="border px-2 py-1 rounded w-full" required>
    </label>

    <label class="block">
        Prix unitaire (FCFA) :
        <input type="number" step="0.1" name="prix_unitaire" class="border px-2 py-1 rounded w-full" required>
    </label>

    <label class="block">
        Date :
        <input type="date" name="date" class="border px-2 py-1 rounded w-full" required>
    </label>

    <div class="flex space-x-2">
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Ajouter</button>
        <a href="{{ route('consommations.index') }}" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Retour</a>
    </div>
</form>
@endsection