<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;

// Redirection de la page d'accueil vers la liste des notes
Route::get('/', function () {
    return redirect()->route('notes.index');
});

// Route liste des notes (index)
Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');

// Routes CRUD pour NoteController (create, store, show, edit, update, destroy)
Route::resource('notes', NoteController::class)->except(['index']);
