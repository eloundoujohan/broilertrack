<!DOCTYPE html>
<html>
<head>
    <title>Rapport des Mortalités</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 5px; text-align: center; }
    </style>
</head>
<body>
    <h2>Rapport des Mortalités</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Lot</th>
                <th>Nombre de morts</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mortalites as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td>{{ $m->lot->nom }}</td>
                <td>{{ $m->nombre }}</td>
                <td>{{ $m->date_deces }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>