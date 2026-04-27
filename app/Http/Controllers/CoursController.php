<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\Filiere;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $cours= Cours::all();
            return view("cours.index" , compact("cours"));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $filieres=Filiere::all();
       return view('cours.create', compact('filieres'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $filieres=Filiere::find(1);
       $request['filiere_id'] =$filieres->id;


       $validatedData=$request->validate([
        'nom'=>'required|string|max:255',
        'descrption'=>'required|string|max:355',
        'filiere_id'=>'required|numeric|exists:filieres,id',
       ]);

       Cours::create($validatedData);
       return redirect()->route('cours.index')->with('success' , 'Cours enregistrer avec success !');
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
