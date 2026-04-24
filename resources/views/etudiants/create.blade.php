@extends('layouts.master')


@section('formulaire')

<form action="etudiants/create"  method="POST"  class="form-container">
        @csrf
   @include('partials/etudiants.etudiant-form')
</form>
@endsection