<?php

use App\Http\Controllers\CoursController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FiliereController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('filieres' , FiliereController::class);
Route::resource('etudiants' , EtudiantController::class);
Route::resource('cours' , CoursController::class);