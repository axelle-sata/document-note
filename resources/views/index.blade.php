@extends('layout')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Liste des notes</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('notes.create') }}" class="btn btn-primary mb-3">➕ Nouvelle note</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Contenu</th>
                <th>Voir</th>
                <th>Modifier</th>
                <th>Supprimer</th>
            </tr>
        </thead>
        <tbody>
            @forelse($notes as $note)
            <tr>
                <td>{{ $note->title }}</td>
                <td>{{ $note->content }}</td>
                <td>
                    <a href="{{ route('notes.show', $note) }}" class="btn btn-info btn-sm">Voir</a>
                </td>
                <td>
                    <a href="{{ route('notes.edit', $note) }}" class="btn btn-warning btn-sm">Modifier</a>
                </td>
                <td>
                    <form action="{{ route('notes.destroy', $note) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Aucune note trouvée.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <hr>
    
</div>
@endsection
