<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    // Liste toutes les notes
    public function index()
    {
        $notes = Note::all();
        return view('index', compact('notes')); // Vue = resources/views/index.blade.php
    }

    // Affiche le formulaire de création d'une note
    public function create()
    {
        $note = new Note(); // nécessaire pour le form.blade.php
        return view('form', compact('note'));
    }

    // Enregistre une nouvelle note
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|max:255',
            'content' => 'required',
        ]);

        Note::create($request->all());

        return redirect()->route('notes.index')->with('success', 'Note créée avec succès.');
    }

    // Affiche une note spécifique
    public function show(Note $note)
    {
        return view('show', compact('note')); // Vue = resources/views/show.blade.php
    }

    // Affiche le formulaire d’édition d’une note
    public function edit(Note $note)
    {
        return view('form', compact('note')); // Réutilise form.blade.php
    }

    // Met à jour une note existante
    public function update(Request $request, Note $note)
    {
        $request->validate([
            'title'   => 'required|max:255',
            'content' => 'required',
        ]);

        $note->update($request->all());

        return redirect()->route('notes.index')->with('success', 'Note mise à jour avec succès.');
    }

    // Supprime une note
    public function destroy(Note $note)
    {
        $note->delete();

        return redirect()->route('notes.index')->with('success', 'Note supprimée avec succès.');
    }
}
