<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Poulailler</title>

    <!-- Tailwind CSS et JS via Vite -->
    @vite(['resources/css/app.css','resources/js/app.js'])

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-green-700 text-white flex flex-col p-6">
        <h2 class="text-3xl font-bold mb-8">🐔 Poulailler</h2>

        <nav class="flex-1 space-y-2">
            <a href="{{ route('dashboard') }}" class="block p-2 rounded hover:bg-green-600 {{ request()->routeIs('dashboard') ? 'bg-green-900' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('lots.index') }}" class="block p-2 rounded hover:bg-green-600 {{ request()->routeIs('lots.*') ? 'bg-green-900' : '' }}">
                Lots
            </a>
            <a href="{{ route('ventes.index') }}" class="block p-2 rounded hover:bg-green-600 {{ request()->routeIs('ventes.*') ? 'bg-green-900' : '' }}">
                Ventes
            </a>
            <a href="{{ route('vaccinations.index') }}" class="block p-2 rounded hover:bg-green-600 {{ request()->routeIs('vaccinations.*') ? 'bg-green-900' : '' }}">
                Vaccinations
            </a>
            <a href="{{ route('consommations.index') }}" class="block p-2 rounded hover:bg-green-600 {{ request()->routeIs('consommations.*') ? 'bg-green-900' : '' }}">
                Consommations
            </a>
            <a href="{{ route('mortalites.index') }}" class="block p-2 rounded hover:bg-green-600 {{ request()->routeIs('mortalites.*') ? 'bg-green-900' : '' }}">
                Mortalités
            </a>
        </nav>

        <div class="mt-auto">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 p-2 rounded">Se déconnecter</button>
            </form>
        </div>
    </aside>

    <!-- Contenu principal -->
    <div class="flex-1 flex flex-col overflow-auto">

        <!-- Header -->
        <header class="bg-white shadow p-4 flex justify-between items-center">
            <h1 class="text-xl font-bold">Bienvenue, {{ auth()->user()->name }}</h1>
            <span class="text-gray-500">{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</span>
        </header>

        <!-- Main content -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

</body>
</html>