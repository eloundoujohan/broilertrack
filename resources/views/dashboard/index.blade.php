{{-- resources/views/dashboard/index.blade.php --}}
@extends('layouts.app')

@section('content')

{{-- Inclure les alertes session --}}
@include('dashboard.alerts')

{{-- Cards principales --}}
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-8">
    <a href="{{ route('lots.index') }}" class="bg-blue-500 hover:bg-blue-600 text-white p-6 rounded shadow flex flex-col items-center justify-center transition">
        <h2 class="text-gray-100 text-lg">Lots</h2>
        <p class="text-3xl font-bold">{{ $totalLots }}</p>
    </a>

    <a href="{{ route('vaccinations.index') }}" class="bg-green-500 hover:bg-green-600 text-white p-6 rounded shadow flex flex-col items-center justify-center transition">
        <h2 class="text-gray-100 text-lg">Vaccinations</h2>
        <p class="text-3xl font-bold">{{ $totalVaccinations }}</p>
    </a>

    <a href="{{ route('consommations.index') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white p-6 rounded shadow flex flex-col items-center justify-center transition">
        <h2 class="text-gray-100 text-lg">Consommations</h2>
        <p class="text-3xl font-bold">{{ $totalConsommations }}</p>
    </a>

    <a href="{{ route('mortalites.index') }}" class="bg-red-500 hover:bg-red-600 text-white p-6 rounded shadow flex flex-col items-center justify-center transition">
        <h2 class="text-gray-100 text-lg">Mortalités</h2>
        <p class="text-3xl font-bold">{{ $totalMortalites }}</p>
    </a>
</div>

{{-- Bouton pour ajouter une vente --}}
<div class="mb-6 text-center">
    <a href="{{ route('ventes.create') }}" 
       class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-3 rounded shadow inline-block transition">
        ➕ Ajouter une vente
    </a>
</div>

{{-- Alertes mortalité --}}
@if($alertMortalite->count())
<div class="bg-red-50 border-l-4 border-red-600 text-red-700 p-4 rounded mb-6 max-w-4xl mx-auto">
    <strong class="font-bold">Alertes mortalités :</strong>
    <ul class="mt-2 list-disc list-inside">
        @foreach($alertMortalite as $a)
        <li>{{ $a->lot->nom }} : {{ $a->nombre }} morts le {{ \Carbon\Carbon::parse($a->date_deces)->format('d/m/Y') }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- Vaccinations à venir --}}
@if($vaccinationsProchaines->count())
<div class="bg-blue-50 border-l-4 border-blue-600 text-blue-700 p-4 rounded mb-6 max-w-4xl mx-auto">
    <strong class="font-bold">Vaccinations à venir (7 jours) :</strong>
    <ul class="mt-2 list-disc list-inside">
        @foreach($vaccinationsProchaines as $v)
        <li>{{ $v->lot->nom }} : {{ $v->vaccin->nom }} le {{ \Carbon\Carbon::parse($v->date_vaccination)->format('d/m/Y') }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- Graphiques --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 max-w-6xl mx-auto">

    {{-- Mortalités --}}
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-gray-500 mb-2 font-semibold text-center">Mortalités par date</h2>
        <div class="relative h-80">
            <canvas id="mortalitesChart"></canvas>
        </div>
    </div>

    {{-- Vaccinations --}}
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-gray-500 mb-2 font-semibold text-center">Vaccinations par date</h2>
        <div class="relative h-80">
            <canvas id="vaccinationsChart"></canvas>
        </div>
    </div>

</div>

{{-- ============================= --}}
{{-- BILAN DE FIN DE CYCLE --}}
{{-- ============================= --}}
@if(isset($bilansCycles) && count($bilansCycles))
<div class="bg-white p-6 rounded shadow mt-10 max-w-6xl mx-auto">
    <h2 class="text-xl font-bold text-center mb-6 text-gray-700">📊 Bilan de fin de cycle</h2>

    <table class="w-full border border-gray-200">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Lot</th>
                <th class="p-2 border">Départ</th>
                <th class="p-2 border">Morts</th>
                <th class="p-2 border">Vendus</th>
                <th class="p-2 border">Dépenses</th>
                <th class="p-2 border">Revenus</th>
                <th class="p-2 border">Bénéfice</th>
                <th class="p-2 border">Taux mortalité</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bilansCycles as $b)
            <tr class="text-center">
                <td class="border p-2">{{ $b['lot'] }}</td>
                <td class="border p-2">{{ $b['depart'] }}</td>
                <td class="border p-2 text-red-600">{{ $b['morts'] }}</td>
                <td class="border p-2">{{ $b['vendus'] }}</td>
                <td class="border p-2">{{ number_format($b['depenses']) }} FCFA</td>
                <td class="border p-2">{{ number_format($b['revenus']) }} FCFA</td>
                <td class="border p-2 font-bold text-green-600">{{ number_format($b['benefice']) }} FCFA</td>
                <td class="border p-2">{{ $b['taux_mortalite'] }} %</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- Scripts Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const chartOptions = {
    responsive:true,
    maintainAspectRatio:false,
    scales:{ y:{ beginAtZero:true } }
};

new Chart(document.getElementById('mortalitesChart'),{
    type:'line',
    data:{
        labels:[@foreach($mortalitesGraph as $m) "{{ $m->date }}", @endforeach],
        datasets:[{
            label:'Nombre de morts',
            data:[@foreach($mortalitesGraph as $m) {{ $m->total }}, @endforeach],
            borderColor:'rgba(220,38,38,1)',
            backgroundColor:'rgba(220,38,38,0.2)',
            fill:true,
            tension:0.3
        }]
    },
    options:chartOptions
});

new Chart(document.getElementById('vaccinationsChart'),{
    type:'line',
    data:{
        labels:[@foreach($vaccinationsGraph as $v) "{{ $v->date }}", @endforeach],
        datasets:[{
            label:'Nombre de vaccinations',
            data:[@foreach($vaccinationsGraph as $v) {{ $v->total }}, @endforeach],
            borderColor:'rgba(34,197,94,1)',
            backgroundColor:'rgba(34,197,94,0.2)',
            fill:true,
            tension:0.3
        }]
    },
    options:chartOptions
});
</script>

@endsection