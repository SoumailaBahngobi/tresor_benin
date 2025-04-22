
@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Categorie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@if($errors->any())
@foreach($errors ->all() as $error)
    <div class="text-danger">{{$error}} </div>
    
@endforeach
    
@endif
    
    <div class="container mt-5">
        <h1>Ajouter un Categorie</h1>
        <form action="{{ route('categorie.store',['categorie' => 'idCategorie']) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nom  Categorie:</label>
                <input type="text" class="form-control" id="name" name="nomCategorie" required>
                @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('categorie.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@endsection