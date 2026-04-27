

   <tr>      
            <td>{{ $etudiant['nom'] }}</td>
            <td>{{ $etudiant['email'] }}</td>
            <td>{{ $etudiant['sexe'] }}</td>
            <td>{{ $etudiant->filiere->nom }}</td>
            <td>{{ $etudiant['telephone'] }}</td>
            <td> <button> <a href="{{ route('etudiants.edit', $etudiant->id) }}" class="btn-edit">
        Modifier
    </a></button></td>
            <td>
    <form action="{{ route('etudiants.destroy', $etudiant->id) }}" method="POST" onsubmit="return confirm('Es-tu sûr de vouloir supprimer cet étudiant ?');">
        @csrf
        @method('DELETE')
        <button type="submit" style="color: red; border: none; background: none; cursor: pointer;">
            Supprimer
        </button>
    </form>
</td>

<td>
    <a href="{{ route('etudiants.show', $etudiant->id) }}">
        {{ $etudiant->nom }}
    </a>
</td>
    </tr>