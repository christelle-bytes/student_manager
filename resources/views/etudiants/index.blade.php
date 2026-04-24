@extends('layouts.master')

@section('title')
Les etudiants
@endsection

@section('listesEtudiants')
<a href="/">Page d'accueil</a>
<h2> Les étudiants </h2>

<table>
    <thead>
       <tr>
           <th>Nom</th>
           <th>email</th>
           <th>sexe</th>
           <th>filiere_id</th>
           <th>telephone</th>
        </tr>
       
    </thead>

    <tbody>
        @each('partials.etudiants.etudiant' , $etudiants , 'etudiant' , 'partials.etudiants.no-etudiants')
    </tbody>
</table>
@endsection