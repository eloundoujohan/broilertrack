@extends('layouts.app')

@section('content')
<h1>Modifier Vaccin</h1>
<form action="{{ route('vaccins.update', $vaccin->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Nom:</label>
    <input type="text" name="nom" value="{{ $vaccin->nom }}"><br><br>
    <label>Description:</label>
    <input type="text" name="description" value="{{ $vaccin->description }}"><br><br>
    <button type="submit">Modifier</button>
</form>
<a href="{{ route('vaccins.index') }}">Retour</a>
@endsection