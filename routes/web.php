<?php

use App\Http\Controllers\CoursController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;

Route::resource('/', PagesController::class);


Route::resource('filieres' , FiliereController::class);
Route::resource('etudiants' , EtudiantController::class);
Route::resource('cours' , CoursController::class);