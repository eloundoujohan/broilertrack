@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-4 gap-6 mb-8">

<div class="bg-white p-6 rounded shadow">
<h2 class="text-gray-500">Lots</h2>
<p class="text-2xl font-bold">{{ $lots }}</p>
</div>

<div class="bg-white p-6 rounded shadow">
<h2 class="text-gray-500">Vaccinations</h2>
<p class="text-2xl font-bold">{{ $vaccinations }}</p>
</div>

<div class="bg-white p-6 rounded shadow">
<h2 class="text-gray-500">Consommations</h2>
<p class="text-2xl font-bold">{{ $consommations }}</p>
</div>

<div class="bg-white p-6 rounded shadow">
<h2 class="text-gray-500">Mortalités</h2>
<p class="text-2xl font-bold">{{ $mortalites }}</p>
</div>

</div>


<div class="bg-white p-6 rounded shadow">

<canvas id="statsChart"></canvas>

</div>


<script>

const ctx = document.getElementById('statsChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Lots','Vaccinations','Consommations','Mortalités'],
        datasets: [{
            label: 'Statistiques',
            data: [
                {{ $lots }},
                {{ $vaccinations }},
                {{ $consommations }},
                {{ $mortalites }}
            ]
        }]
    }
});

</script>

@endsection