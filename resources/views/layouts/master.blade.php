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

        @include('layouts.header')
        
    <h1>Bienvenue a HighFive university</h1>
    
        @yield('listesEtudiants')
        @yield('listesFilieres')
        @yield('listesCours')
        @yield('formulaire')
        @yield('content')




</body>
</html>