@extends('layouts.master')

@section('formulaire')

<form action=" {{ route('filieres.store')}} "  method="POST"  class="form-container">
    @csrf
    @include('partials/filieres.filiere-form')
</form>
@endsection