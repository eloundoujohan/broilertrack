<tbody>
@forelse($vaccinations as $v)
<tr>
    <td>{{ $v->id }}</td>
    <td>{{ $v->lot->nom }}</td>
    <td>{{ $v->vaccin->nom }}</td>
    <td>{{ $v->date_vaccination }}</td>
    <td>
        <a href="{{ route('vaccinations.show', $v->id) }}">Voir</a>
        <a href="{{ route('vaccinations.edit', $v->id) }}">Modifier</a>
    </td>
</tr>
@empty
<tr>
    <td colspan="5">Aucune vaccination trouvée.</td>
</tr>
@endforelse
</tbody>