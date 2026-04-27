@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Profil de l'étudiant</h2>
    
    <div class="card">
        <div class="card-header">
            <h3>{{ $etudiant->nom }} {{ $etudiant->prenom }}</h3>
        </div>
        <div class="card-body">
            <p><strong>Email :</strong> {{ $etudiant->email }}</p>
            <p><strong>Téléphone :</strong> {{ $etudiant->telephone }}</p>
            <p><strong>Sexe :</strong> {{ $etudiant->sexe == 'M' ? 'Masculin' : 'Féminin' }}</p>
            <p><strong>Date de naissance :</strong> {{ \Carbon\Carbon::parse($etudiant->date_naissance)->format('d/m/Y') }}</p>
            <hr>
            <p><strong>Filière :</strong> {{ $etudiant->filiere->nom ?? 'Non définie' }}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Retour</a>
            <a href="{{ route('etudiants.edit', $etudiant->id) }}" class="btn btn-warning">Modifier</a>
        </div>
    </div>
</div>
@endsection