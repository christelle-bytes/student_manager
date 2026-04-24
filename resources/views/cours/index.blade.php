@extends("layouts.master")


@section('title')
Les cours
@endsection

@section('listesEtudiants')
<a href="/">Page d'accueil</a>
<h2> Les cours</h2>

<table>
    <thead>
       <tr>
           <th>Nom</th>
           <th>description</th>
        </tr>
       
    </thead>

    <tbody>
     
        @each('partials.cours.cours' , $cours , 'cours' , 'partials.cours.no-cours')
    </tbody>
</table>
@endsection