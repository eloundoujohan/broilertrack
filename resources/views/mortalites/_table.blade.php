<tbody>
@forelse($mortalites as $m)
<tr>
    <td>{{ $m->id }}</td>
    <td>{{ $m->lot->nom }}</td>
    <td>{{ $m->nombre }}</td>
    <td>{{ $m->date_deces }}</td>
    <td>
        <a href="{{ route('mortalites.show', $m->id) }}">Voir</a>
        <a href="{{ route('mortalites.edit', $m->id) }}">Modifier</a>
    </td>
</tr>
@empty
<tr>
    <td colspan="5">Aucune mortalité trouvée.</td>
</tr>
@endforelse
</tbody>