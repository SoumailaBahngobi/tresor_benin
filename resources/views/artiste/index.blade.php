@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Auteurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Liste des Auteurs</h1>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <a href="{{ route('artiste.create') }}" class="btn btn-primary mb-3">Ajouter un Artiste</a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prenom</th>
                    <th>Telephone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($artistes as $artiste)
                    <tr>
                        <td>{{ $artiste->idArtiste}}</td>
                        <td>{{ $artiste->nom }}</td>
                        <td>{{ $artiste->prenom }}</td>
                        <td>{{ $artiste->telephone }}</td>
                        <td>
                           <a href="{{ route('artiste.edit', [$artiste->idArtiste]) }}" class="btn btn-warning btn-sm">Modifier</a>
                            {{-- <form action="{{ route('artistes.destroy', [$artiste->idArtiste]) }}" method="POST" style="display: inline;"> --}}
                            <form action="{{ route('artiste.destroy', [$artiste->idArtiste]) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet auteur ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3">Aucun auteur trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@endsection