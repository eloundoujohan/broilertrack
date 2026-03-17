@extends('layouts.app')

@section('content')
<h1>Détails de l’aliment</h1>
<p><strong>Nom:</strong> {{ $aliment->nom }}</p>
<p><strong>Quantité:</strong> {{ $aliment->quantite }} kg</p>
<a href="{{ route('aliments.index') }}">Retour</a>
@endsection