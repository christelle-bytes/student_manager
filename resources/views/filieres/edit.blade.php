@extends('layouts.master')

@section('formulaire')
<form action="{{ route('filiers.update', $filiere->id) }}" method="POST">
    @csrf
    @method('PUT') {{-- Indispensable pour que Laravel sache que c'est une modification --}}

    @include('partials/filieres.filiere-form')

    <button type="submit">Mettre à jour</button>
</form>


@endsection