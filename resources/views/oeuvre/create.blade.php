@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h1 class="mb-0">Créer une œuvre</h1>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('oeuvre.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="nom" class="form-label"><i class="bi bi-card-heading me-2" name="nom"></i> Nom
                                de l'œuvre</label>
                            <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom"
                                name="nom" value="{{ old('nom') }}" placeholder="Nom de l'œuvre" required>
                            @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="artiste" class="form-label"><i class="bi bi-person me-2"
                                            name="artiste"></i>
                                        Artiste</label>
                                    <select class="form-select @error('artiste') is-invalid @enderror" name="artiste"
                                        id="artiste" aria-label="Sélectionner un artiste" required>
                                        <option value="" disabled {{ old('artiste') ? '' : 'selected' }}>Sélectionner un
                                            artiste</option>
                                        @if ($artistes->count() > 0)
                                        @foreach ($artistes as $artiste)
                                        <option value="{{ $artiste->idArtiste }}" {{ old('idArtiste')==$artiste->
                                            idArtiste ? 'selected' : '' }}>{{$artiste->nom }} {{$artiste->prenom }}
                                        </option>

                                        @endforeach
                                        @else
                                        <option value="" disabled>Pas d'artiste disponible</option>
                                        @endif
                                    </select>
                                    @error('artiste')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="categorie" class="form-label"><i class="bi bi-bookmark me-2"
                                            name="categorie"></i>
                                        Catégorie</label>
                                    <select class="form-select @error('categorie') is-invalid @enderror"
                                        name="categorie" id="categorie" aria-label="Sélectionner une catégorie"
                                        required>
                                        <option value="" disabled {{ old('categorie') ? '' : 'selected' }}>Sélectionner
                                            une catégorie</option>
                                        @if ($categories->count() > 0)
                                        @foreach ($categories as $categorie)
                                        <option value="{{ $categorie->idCategorie }}" {{
                                            old('idCategorie')==$categorie->
                                            idCategorie ? 'selected' : '' }}>{{
                                            $categorie->nomCategorie }}</option>
                                        @endforeach
                                        @else
                                        <option value="" disabled>Pas de catégorie disponible</option>
                                        @endif
                                    </select>
                                    @error('categorie')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="annee" class="form-label"><i class="bi bi-calendar-date me-2" name="annee"></i>
                                Année de
                                création</label>
                            <input type="number" class="form-control @error('annee') is-invalid @enderror" id="annee"
                                name="annee" value="{{ old('annee', date('Y')) }}" placeholder="Année de création"
                                required>
                            @error('annee')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label"><i class="bi bi-file-earmark-text me-2"
                                    name="description"></i>
                                Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" name="description"
                                id="description" rows="4"
                                placeholder="Description de l'œuvre">{{ old('description') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label"><i class="bi bi-image me-2" name="image"></i> Image de
                                l'œuvre</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" name="image"
                                id="image" accept="image/*">
                            <small class="form-text text-muted">Formats acceptés : jpeg, png, gif, svg.</small>
                            @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save me-2"></i> Enregistrer l'œuvre
                            </button>
                            <a href="{{ route('oeuvre.index') }}" class="btn btn-secondary"><i
                                    class="bi bi-arrow-left me-2"></i> Retour à la liste</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection