@extends('layouts.master')

@section('formulaire')
<form action="{{ route('etudiants.update', $etudiant->id) }}" method="POST">
    @csrf
    @method('PUT') {{-- Indispensable pour que Laravel sache que c'est une modification --}}

    @include('partials/etudiants.etudiant-form')

    <button type="submit">Mettre à jour</button>
</form>


@endsection