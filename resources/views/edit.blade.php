<!DOCTYPE html>
<html>
<head>
    <title>Modifier la note</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1>✏️ Modifier la note</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('notes.update', $note) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">Titre</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $note->title) }}">
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Contenu</label>
            <textarea name="content" class="form-control">{{ old('content', $note->content) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
        <a href="{{ route('index') }}" class="btn btn-secondary">⬅️ Retour</a>
    </form>
</div>
</body>
</html>
