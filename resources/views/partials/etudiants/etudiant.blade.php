

   <tr>      
            <td>{{ $etudiant['nom'] }}</td>
            <td>{{ $etudiant['email'] }}</td>
            <td>{{ $etudiant['sexe'] }}</td>
            <td>{{ $etudiant->filiere->nom }}</td>
            <td>{{ $etudiant['telephone'] }}</td>
    </tr>