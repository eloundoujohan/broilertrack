@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Modifier le Lot</h1>

<form action="{{ route('lots.update', $lot->id) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <label class="block">
        Nom :
        <input type="text" name="nom" value="{{ old('nom', $lot->nom) }}" class="border px-2 py-1 rounded w-full" required>
    </label>

    <label class="block">
        Race :
        <input type="text" name="race" value="{{ old('race', $lot->race) }}" class="border px-2 py-1 rounded w-full" required>
    </label>

    <label class="block">
        Nombre :
        <input type="number" name="nombre" value="{{ old('nombre', $lot->nombre) }}" min="1" class="border px-2 py-1 rounded w-full" required>
    </label>

    <label class="block">
        Prix unitaire (FCFA) :
        <input type="number" step="0.01" name="prix_unitaire" value="{{ old('prix_unitaire', $lot->prix_unitaire) }}" min="0" class="border px-2 py-1 rounded w-full" required>
    </label>

    <label class="block">
        Âge initial (jours) :
        <input type="number" name="age_initial" value="{{ old('age_initial', $lot->age_initial) }}" min="0" class="border px-2 py-1 rounded w-full">
        <small class="text-gray-500">0 si achat de poussins</small>
    </label>

    <label class="block">
        Poids moyen initial (g) :
        <input type="number" step="0.01" name="poids_initial" value="{{ old('poids_initial', $lot->poids_initial) }}" class="border px-2 py-1 rounded w-full">
        <small class="text-gray-500">Optionnel si achat de poulets déjà élevés</small>
    </label>

    <label class="block">
        Durée de vente (jours) :
        <input type="number" name="duree_vente" value="{{ old('duree_vente', $lot->duree_vente) }}" min="1" class="border px-2 py-1 rounded w-full">
    </label>

    <label class="block">
        Date d'arrivée :
        <input type="date" name="date_arrivee" value="{{ old('date_arrivee', $lot->date_arrivee) }}" class="border px-2 py-1 rounded w-full">
    </label>

    <div class="flex space-x-2">
        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Modifier</button>
        <a href="{{ route('lots.index') }}" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Retour</a>
    </div>
</form>
@endsection