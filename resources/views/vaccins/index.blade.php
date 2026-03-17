@extends('layouts.app')

@section('content')
<h1>Liste des Vaccins</h1>

<table border="1">
    <tr>
        <th>Nom</th>
        <th>Description</th>
        <th>Prix</th>
        <th>Dose</th>
        <th>Unité</th>
        <th>Actions</th>
    </tr>
    @foreach ($vaccins as $vaccin)
    <tr>
        <td>{{ $vaccin->nom }}</td>
        <td>{{ $vaccin->description }}</td>
        <td>{{ $vaccin->prix }}</td>
        <td>{{ $vaccin->dose }}</td>
        <td>{{ $vaccin->unite }}</td>
        <td>
            <a href="{{ route('vaccins.edit', $vaccin->id) }}">Modifier</a>
        </td>
    </tr>
    @endforeach
</table>

<a href="{{ route('vaccins.create') }}">Ajouter un vaccin</a>
@endsection