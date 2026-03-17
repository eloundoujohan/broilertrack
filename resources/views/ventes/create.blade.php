@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">

    <h1 class="text-3xl font-bold mb-6">Ajouter une Vente</h1>

    {{-- Alertes succès --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Alertes erreurs --}}
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulaire --}}
    <form action="{{ route('ventes.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf

        {{-- Lot --}}
        <label class="block">
            Lot :
            <select name="id_lot" id="lot_select" class="border px-3 py-2 rounded w-full" required>
                <option value="">Choisir un lot</option>
                @foreach($lots as $lot)
                    <option value="{{ $lot->id }}" data-prix="{{ $lot->prix_unitaire }}">
                        {{ $lot->nom }} - {{ $lot->race }}
                    </option>
                @endforeach
            </select>
        </label>

        {{-- Nombre de poulets --}}
        <label class="block">
            Nombre de poulets vendus :
            <input type="number" name="nombre_poulets_vendus" id="nombre_input" value="{{ old('nombre_poulets_vendus') }}" min="1" class="border px-3 py-2 rounded w-full" required>
        </label>

        {{-- Date de vente --}}
        <label class="block">
            Date de vente :
            <input type="date" name="date_vente" value="{{ old('date_vente') }}" class="border px-3 py-2 rounded w-full" required>
        </label>

        {{-- Poids réel --}}
        <label class="block">
            Poids réel (kg) :
            <input type="number" step="0.01" name="poids_reel" id="poids_input" value="{{ old('poids_reel') }}" class="border px-3 py-2 rounded w-full">
        </label>

        {{-- Prix conseillé (readonly) --}}
        <label class="block">
            Prix conseillé (FCFA) :
            <input type="number" id="prix_conseille" class="border px-3 py-2 rounded w-full bg-gray-100" readonly>
        </label>

        {{-- Prix unitaire --}}
        <label class="block">
            Prix unitaire (FCFA) :
            <input type="number" step="1" name="prix_unitaire" id="prix_input" value="{{ old('prix_unitaire') }}" class="border px-3 py-2 rounded w-full" required>
        </label>

        {{-- Prix total --}}
        <label class="block">
            Prix total (FCFA) :
            <input type="number" step="1" name="prix_total" id="prix_total" value="{{ old('prix_total') }}" class="border px-3 py-2 rounded w-full" readonly>
        </label>

        {{-- Boutons --}}
        <div class="flex space-x-2 mt-4">
            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Ajouter la vente</button>
            <a href="{{ route('ventes.index') }}" class="bg-gray-700 text-white px-6 py-2 rounded hover:bg-gray-800">Retour</a>
        </div>
    </form>
</div>

{{-- Script JS pour calcul automatique du prix conseillé et total --}}
<script>
const lotSelect = document.getElementById('lot_select');
const nombreInput = document.getElementById('nombre_input');
const poidsInput = document.getElementById('poids_input');
const prixInput = document.getElementById('prix_input');
const totalInput = document.getElementById('prix_total');
const conseilleInput = document.getElementById('prix_conseille');

function calculerPrix() {
    const nombre = parseFloat(nombreInput.value || 0);
    const poids = parseFloat(poidsInput.value || 0);

    // Prix conseillé par poulet selon la grille réaliste
    let prixConseilleParPoulet = 0;
    if (poids >= 1 && poids <= 1.2) prixConseilleParPoulet = 1200;
    else if (poids <= 1.5) prixConseilleParPoulet = 1600;
    else if (poids <= 1.9) prixConseilleParPoulet = 2000;
    else if (poids <= 2.2) prixConseilleParPoulet = 3000;
    else if (poids <= 2.4) prixConseilleParPoulet = 3500;
    else if (poids <= 2.6) prixConseilleParPoulet = 4000;
    else if (poids <= 2.8) prixConseilleParPoulet = 4500;
    else if (poids <= 3.0) prixConseilleParPoulet = 5000;
    else if (poids <= 3.5) prixConseilleParPoulet = 6000;
    else if (poids <= 4.0) prixConseilleParPoulet = 7000;
    else if (poids <= 4.5) prixConseilleParPoulet = 8000;
    else if (poids <= 5.0) prixConseilleParPoulet = 11000;
    else prixConseilleParPoulet = 11000; // max 5kg

    // Prix total conseillé
    conseilleInput.value = prixConseilleParPoulet * nombre;

    // Prix total réel
    const prixUnitaire = parseFloat(prixInput.value || 0);
    totalInput.value = (nombre * prixUnitaire).toFixed(0);
}

// Événements pour recalculer automatiquement
lotSelect.addEventListener('change', calculerPrix);
nombreInput.addEventListener('input', calculerPrix);
poidsInput.addEventListener('input', calculerPrix);
prixInput.addEventListener('input', calculerPrix);
window.addEventListener('DOMContentLoaded', calculerPrix);
</script>
@endsection