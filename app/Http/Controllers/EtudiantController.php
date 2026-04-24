<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Filiere;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etudiants=Etudiant::all();
       return view("etudiants.index" , compact('etudiants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('etudiants.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $filiere=Filiere::find(1);

         $request['filiere_id'] = $filiere->id;
        $validatedData=$request->validate([
             '_token' => 'required|string',
            'nom'=>'required|string',
            'prenom'=>'required|string',
            'email'=>'required|string',
            'telephone'=>'required|string',
            'date_naissance'=>'required|date',
            'sexe'=>'required|enum',
            'filiere_id'=>'required|numeric|exists:filiere,id',
        ]);

       $etud=Filiere::create($validatedData);

       return redirect('/etudiants')->with(['success_message' => 'L\'etudiant a étè créé avec succès!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
