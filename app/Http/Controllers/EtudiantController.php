<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $etudiants = Etudiant::all();
        return view('index', compact('etudiants'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        return view('create');
    }

    // Enregistrer un nouvel étudiant
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'email' => 'required|email|unique:etudiants',
            'telephone' => 'required'
        ]);

        Etudiant::create($request->all());
        return redirect()->route('etudiants.index')->with('success', 'Étudiant ajouté avec succès !');
    }

    // Afficher le formulaire d’édition
    public function edit($id)
    {
        $etudiant = Etudiant::findOrFail($id);
        return view('edit', compact('etudiant'));
    }

    // Mettre à jour
    public function update(Request $request, $id)
    {
        $etudiant = Etudiant::findOrFail($id);

        $request->validate([
            'nom' => 'required',
            'email' => 'required|email|unique:etudiants,email,'.$id,
            'telephone' => 'required'
        ]);

        $etudiant->update($request->all());
        return redirect()->route('etudiants.index')->with('success', 'Étudiant modifié avec succès !');
    }

    // Supprimer
    public function destroy($id)
    {
        Etudiant::destroy($id);
        return redirect()->route('etudiants.index')->with('success', 'Étudiant supprimé avec succès !');
    }
}