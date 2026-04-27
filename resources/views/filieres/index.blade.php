@extends('layouts.master')

@section('title')
Filieres
@endsection

@section('listesFilieres')
<a href="/filieres/create">Ajouter une filiere</a> <br>
<a href="/">Page d'accueil</a>
<h2> Les Filieres </h2>

<table>
    <thead>
       <tr>
           <th>Nom</th>
        </tr>
       
    </thead>

    <tbody>
      
        @each('partials.filieres.filiere' , $filiere , 'filiere' , 'partials.filieres.no-filiere')
    </tbody>
</table>
@endsection