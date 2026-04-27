@extends('layouts.master')


@section('formulaire')
<a href="/">Page d'accueil</a>

<form action = "{{ route('etudiants.store') }}"  method="POST"  class="form-container">
        @csrf
   @include('partials/etudiants.etudiant-form')
</form>
@endsection