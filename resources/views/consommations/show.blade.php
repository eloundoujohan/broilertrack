@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('consommations.index') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        ← Retour
    </a>
</div>

<h2 class="text-2xl font-bold mb-4">Détails de la consommation</h2>

<div class="bg-white shadow rounded p-4">
    <p><strong>Lot :</strong> {{ $consommation->lot->nom ?? '-' }}</p>
    <p><strong>Aliment :</strong> {{ $consommation->aliment->nom ?? '-' }}</p>
    <p><strong>Quantité :</strong> {{ $consommation->quantite }}</p>
    <p><strong>Date :</strong> {{ $consommation->date->format('d/m/Y') }}</p>
</div>
@endsection