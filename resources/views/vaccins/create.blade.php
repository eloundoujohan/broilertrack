@extends('layouts.app')

@section('content')
<h1>Ajouter un vaccin</h1>
<form action="{{ route('vaccins.store') }}" method="POST">
    @csrf

    <label>Nom :</label>
    <input type="text" name="nom" required><br><br>

    <label>Description :</label>
    <input type="text" name="description"><br><br>

    <label>Prix :</label>
    <input type="number" name="prix" required step="0.01"><br><br>

    <label>Dose :</label>
    <input type="number" name="dose" step="0.01"><br><br>

    <label>Unité :</label>
    <input type="text" name="unite"><br><br>

    <button type="submit">Ajouter</button>
</form>

<a href="{{ route('vaccins.index') }}">Retour</a>
@endsection