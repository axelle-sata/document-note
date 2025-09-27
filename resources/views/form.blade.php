@extends('layout')

@section('content')
<div class="container mt-5">
    <h2>{{ $note->id ? 'Modifier la note' : 'Créer une nouvelle note' }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $note->id ? route('notes.update', $note) : route('notes.store') }}">
        @csrf
        @if($note->id)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="title" class="form-label">Titre</label>
            <input type="text" name="title" id="title" class="form-control" 
                   value="{{ old('title', $note->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Contenu</label>
            <textarea name="content" id="content" class="form-control" rows="5" required>{{ old('content', $note->content) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">{{ $note->id ? 'Mettre à jour' : 'Créer' }}</button>
        <a href="{{ route('notes.index') }}" class="btn btn-secondary">Retour</a>
    </form>
</div>
@endsection
