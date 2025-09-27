@extends('layout')

@section('content')
<div class="container mt-5">
    <h2>{{ $note->title }}</h2>
    <p>{{ $note->content }}</p>

    <a href="{{ route('notes.index') }}" class="btn btn-secondary">Retour à la liste</a>
    <a href="{{ route('notes.edit', $note) }}" class="btn btn-warning">Modifier</a>

    <form action="{{ route('notes.destroy', $note) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Supprimer</button>
    </form>
</div>
@endsection
