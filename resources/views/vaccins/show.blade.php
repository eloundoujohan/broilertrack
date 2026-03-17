@extends('layouts.app')

@section('content')
<h1>Détails du Vaccin</h1>
<p><strong>Nom:</strong> {{ $vaccin->nom }}</p>
<p><strong>Description:</strong> {{ $vaccin->description }}</p>
<a href="{{ route('vaccins.index') }}">Retour</a>
@endsection