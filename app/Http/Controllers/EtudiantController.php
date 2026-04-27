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
        $filieres=Filiere::all();
       return view('etudiants.create', compact('filieres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $filiere=Filiere::find(1);

         $request['filiere_id'] = $filiere->id;

        $validatedData=$request->validate([
            //  '_token' => 'required|string',
            'nom'=>'required|string|max:255',
            'prenom'=>'required|string|max:255',
            'email'=>'required|email|unique:etudiants,email',
            'telephone'=>'required|string',
            'date_naissance'=>'required|date',
            'sexe'=>'required|in:M,F',
            'filiere_id'=>'required|numeric|exists:filieres,id',
        ]);

      Etudiant::create($validatedData);
      return redirect()->route('etudiants.index')->with('success' , 'Étudiant créé avec succès !');
    }

    /**
     * Display the specified resource.
     */
   public function show($id)
{
    // On récupère l'étudiant ou on affiche une erreur 404 s'il n'existe pas
    // "with('filiere')" permet de charger les infos de la table liée en une seule fois
    $etudiant = Etudiant::with('filiere')->findOrFail($id);

    return view('etudiants.show', compact('etudiant'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
       $etudiant= Etudiant::findOrFail($id);
       $filieres=Filiere::all();

       return view('etudiants.edit' , compact('etudiant' , 'filieres'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    $etudiant = Etudiant::findOrFail($id);

    $validatedData = $request->validate([
        'nom'            => 'required|string|max:255',
        'prenom'         => 'required|string|max:255',
        'email'          => 'required|email|unique:etudiants,email,'.$etudiant->id, // On ignore l'ID actuel pour l'unicité
        'telephone'      => 'required|string',
        'date_naissance' => 'required|date',
        'sexe'           => 'required|in:M,F',
        'filiere_id'     => 'required|exists:filieres,id',
    ]);

    $etudiant->update($validatedData);

    return redirect()->route('etudiants.index')->with('success', 'Étudiant mis à jour !');
}

    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
{
    // 1. On trouve l'étudiant
    $etudiant = Etudiant::findOrFail($id);

    // 2. On le supprime
    $etudiant->delete();

    // 3. On redirige vers la liste avec un message
    return redirect()->route('etudiants.index')->with('success', 'Étudiant supprimé avec succès.');
}
}
