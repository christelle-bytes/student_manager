<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
     $filiere= Filiere ::all();
     return view('filieres.index' , compact('filiere'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    
      return view('filieres.create' );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData=$request->validate([
            'nom' =>'required|string|max:255'
        ]);

        Filiere::create($validatedData);
        return redirect()->route('filieres.index')->with ('success' , 'Filiere enregistrer avec succès!');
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
        $filiere=Filiere::all();
        return view('filieres.edit', compact('filiere'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData=$request->validate([
            'nom' => 'required|string|max:255'
        ]);

         $filiere->update($validatedData);

    return redirect()->route('filiere.index')->with('success', 'filiere mis à jour !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
