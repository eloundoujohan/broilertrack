@extends('layouts.app')

@section('content')

<a href="{{ route('lots.index') }}" 
   class="inline-block bg-green-700 text-white px-4 py-2 rounded hover:bg-green-600 mb-4">
    ← Retour à la liste
</a>

<h1 class="text-2xl font-bold mb-6">Détails du Lot</h1>

<div class="bg-white p-6 rounded shadow">
    <p><strong>ID :</strong> {{ $lot->id }}</p>
    <p><strong>Nom :</strong> {{ $lot->nom }}</p>
    <p><strong>Date création :</strong> {{ $lot->created_at->format('d/m/Y') }}</p>
    <!-- Ajoute ici les autres champs du lot -->
</div>

@endsection