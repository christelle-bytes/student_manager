@extends('layouts.master')


@section('formulaire')
<form action="{{ route('cours.store') }}"  method="POST" class="form-container">

    @csrf
    @include('partials/cours.cours-form')

</form>

@endsection







