@extends('layouts.app')

@section('content')

<a href="{{ route('vaccinations.index') }}" 
   class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 mb-4 inline-block">
   Retour à la liste
</a>

<h1 class="text-2xl font-bold mb-4">Détail de la vaccination</h1>

<div class="bg-white p-6 rounded shadow">

    <p class="mb-2">
        <strong>Lot :</strong> {{ $vaccination->lot->nom ?? '-' }}
    </p>

    <p class="mb-2">
        <strong>Vaccin :</strong> {{ $vaccination->vaccin->nom ?? '-' }}
    </p>

    <p class="mb-2">
        <strong>Date :</strong> {{ \Carbon\Carbon::parse($vaccination->date_vaccination)->format('d/m/Y') }}
    </p>

</div>

@endsection