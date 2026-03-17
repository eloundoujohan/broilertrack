@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Modifier la Vaccination</h1>

<form action="{{ route('vaccinations.update', $vaccination->id) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <label class="block">
        Lot :
        <select name="lot_id" class="border px-2 py-1 rounded w-full" required>
            @foreach($lots as $lot)
                <option value="{{ $lot->id }}" {{ $lot->id == $vaccination->lot_id ? 'selected' : '' }}>
                    {{ $lot->nom }}
                </option>
            @endforeach
        </select>
    </label>

    <label class="block">
        Vaccin :
        <select name="vaccin_id" class="border px-2 py-1 rounded w-full" required>
            @foreach($vaccins as $vaccin)
                <option value="{{ $vaccin->id }}" {{ $vaccin->id == $vaccination->vaccin_id ? 'selected' : '' }}>
                    {{ $vaccin->nom }}
                </option>
            @endforeach
        </select>
    </label>

    <label class="block">
        Date :
        <input type="date" name="date_vaccination" value="{{ $vaccination->date_vaccination }}" class="border px-2 py-1 rounded w-full" required>
    </label>

    <label class="block">
        Dose :
        <input type="text" name="dose" value="{{ $vaccination->dose }}" class="border px-2 py-1 rounded w-full" required>
    </label>

    <label class="block">
        Unité :
        <input type="text" name="unite" value="{{ $vaccination->unite }}" class="border px-2 py-1 rounded w-full" required>
    </label>

    <div class="flex space-x-2">
        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Modifier</button>
        <button type="reset" class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">Réinitialiser</button>
        <a href="{{ route('vaccinations.index') }}" class="bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">Retour</a>
    </div>
</form>
@endsection