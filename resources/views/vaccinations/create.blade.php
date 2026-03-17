@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Ajouter une Vaccination</h1>

<form action="{{ route('vaccinations.store') }}" method="POST" class="space-y-4">
    @csrf

    <label class="block">
        Lot :
        <select name="lot_id" class="border px-2 py-1 rounded w-full" required>
            @foreach($lots as $lot)
                <option value="{{ $lot->id }}">{{ $lot->nom }}</option>
            @endforeach
        </select>
    </label>

    <label class="block">
        Vaccin :
        <select name="vaccin_id" class="border px-2 py-1 rounded w-full" required>
            @foreach($vaccins as $vaccin)
                <option value="{{ $vaccin->id }}">{{ $vaccin->nom }}</option>
            @endforeach
        </select>
    </label>

    <label class="block">
        Date :
        <input type="date" name="date_vaccination" class="border px-2 py-1 rounded w-full" required>
    </label>

    <label class="block">
        Dose :
        <input type="text" name="dose" class="border px-2 py-1 rounded w-full" placeholder="Ex: 1ère dose" required>
    </label>

    <label class="block">
        Unité :
        <input type="text" name="unite" class="border px-2 py-1 rounded w-full" placeholder="Ex: ml, g, comprimés" required>
    </label>

    <div class="flex space-x-2">
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Ajouter</button>
        <button type="reset" class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">Réinitialiser</button>
        <a href="{{ route('vaccinations.index') }}" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Retour</a>
    </div>
</form>
@endsection