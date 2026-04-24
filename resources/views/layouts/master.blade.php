<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset("style.css") }}">
    <!-- <link rel="stylesheet" href="> -->
</head>
<body>
    <h1>Bienvenue a HighFive university</h1>
    
    <a href="/etudiants">voir les etudiants</a> <br>
    <a href="/filieres">Voir les filieres</a> <br>
    <a href="/cours">Voir les cours</a> <br>
    <a href="/etudiants/create">Voir le formulaire</a> <br>
        


        @yield('listesEtudiants')
        @yield('listesFilieres')
        @yield('listesCours')
        @yield('formulaire')




</body>
</html>