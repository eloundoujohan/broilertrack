@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Modifier la Mortalité</h1>

<form action="{{ route('mortalites.update', $mortalite->id) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <label class="block">
        Lot :
        <select name="lot_id" class="border px-2 py-1 rounded w-full">
            @foreach($lots as $lot)
                <option value="{{ $lot->id }}" {{ $lot->id == $mortalite->lot_id ? 'selected' : '' }}>
                    {{ $lot->nom }}
                </option>
            @endforeach
        </select>
    </label>

    <label class="block">
        Date :
        <input type="date" name="date_deces" value="{{ $mortalite->date_deces }}" class="border px-2 py-1 rounded w-full" required>
    </label>

    <label class="block">
        Nombre :
        <input type="number" name="nombre" value="{{ $mortalite->nombre }}" class="border px-2 py-1 rounded w-full" required>
    </label>

    <div class="flex space-x-2">
        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Modifier</button>
        <a href="{{ route('mortalites.index') }}" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Retour</a>
    </div>
</form>
@endsection