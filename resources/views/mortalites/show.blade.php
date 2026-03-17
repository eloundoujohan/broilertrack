@extends('layouts.app')

@section('content')
<h1>Détails de la mortalité</h1>
<p><strong>Lot:</strong> {{ $mortalite->lot->nom }}</p>
<p><strong>Nombre de morts:</strong> {{ $mortalite->nombre }}</p>
<p><strong>Date:</strong> {{ $mortalite->date }}</p>
<a href="{{ route('mortalites.index') }}">Retour</a>
@endsection