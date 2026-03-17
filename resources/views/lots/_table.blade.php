<table border="1" cellpadding="5" cellspacing="0" style="margin-top:15px; width:100%;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Race</th>
            <th>Nombre</th>
            <th>Poids moyen</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($lots as $lot)
        <tr>
            <td>{{ $lot->id }}</td>
            <td>{{ $lot->nom }}</td>
            <td>{{ $lot->race }}</td>
            <td>{{ $lot->nombre }}</td>
            <td>{{ $lot->poids_moyen }}</td>
            <td>
                <a href="{{ route('lots.show', $lot->id) }}">Voir</a>
                <a href="{{ route('lots.edit', $lot->id) }}">Modifier</a>
                <form action="{{ route('lots.destroy', $lot->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6">Aucun lot trouvé.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<!-- Pagination -->
<div style="margin-top:10px;">
    {{ $lots->links() }}
</div>