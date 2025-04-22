@extends('layouts.app')

@section('content')
<div class="container mt-5">
    {{-- Si nous avons une oeuvre $oeuvre, nous éditons, sinon nous créons --}}
    <h1 class="my-4">{{ isset($oeuvre) ? 'Éditer une œuvre' : 'Ajouter une œuvre' }}</h1>

    {{-- Le formulaire est géré par la route "oeuvre.update" si nous éditons, sinon "oeuvre.store" pour la création --}}
    <form method="POST"
        action="{{ isset($oeuvre) ? route('oeuvre.update', ['oeuvre' => $oeuvre->idOeuvre]) : route('oeuvre.store') }}"
        enctype="multipart/form-data">
        @csrf {{-- Token CSRF pour la sécurité --}}
        @if(isset($oeuvre))
        @method('PUT') {{-- Méthode PUT pour les mises à jour --}}
        @endif

        <div class="form-group mb-3">
            <label for="nom" class="form-label">Nom de l'œuvre <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nom" name="nom" value="{{ $oeuvre->nom ?? old('nom') }}"
                placeholder="Entrez le nom de l'œuvre" required>
        </div>

        <div class="form-group mb-3">
            <label for="artiste" class="form-label">Artiste <span class="text-danger">*</span></label>
            <select class="form-select" name="artiste" id="artiste" required>
                <option value="" disabled {{ !isset($oeuvre->artiste) ? 'selected' : '' }}>Sélectionner un artiste
                </option>
                @if ($artistes->count() > 0)
                @foreach ($artistes as $artiste)
                <option value="{{ $artiste->idArtiste}}" {{ isset($oeuvre->artiste) &&
                    $oeuvre->artiste->idArtiste == $artiste->idArtiste ? 'selected' : '' }}>
                    {{ $artiste->nom }} {{ $artiste->prenom }}
                </option>
                @endforeach
                @else
                <option value="" disabled>Pas d'artiste disponible</option>
                @endif
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="categorie" class="form-label">Catégorie <span class="text-danger">*</span></label>
            <select class="form-select" name="categorie" id="categorie" required>
                <option value="" disabled {{ !isset($oeuvre->categorie) ? 'selected' : '' }}>Sélectionner une catégorie
                </option>
                @if ($categories->count() > 0)
                @foreach ($categories as $categorie)
                <option value="{{ $categorie->idCategorie }}" {{ isset($oeuvre->categorie) &&
                    $oeuvre->categorie->idCategorie == $categorie->idCategorie ? 'selected' : '' }}>
                    {{ $categorie->nomCategorie }}
                </option>
                @endforeach
                @else
                <option value="" disabled>Pas de catégorie disponible</option>
                @endif
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="annee" class="form-label">Année <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="annee" name="annee" value="{{ $oeuvre->annee ?? 1900 }}"
                placeholder="Entrez l'année de création" required min="1900" max="{{ date('Y') }}">
        </div>

        <div class="form-group mb-3">
            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
            <textarea class="form-control" name="description" id="description" rows="3"
                placeholder="Entrez la description de l'œuvre"
                required>{{ $oeuvre->description ?? old('description') }}</textarea>
        </div>

        <div class="form-group mb-3">
            <label for="image" class="form-label">Image de l'œuvre</label>
            <input type="file" name="image" id="image" class="form-control">
            @if (isset($oeuvre->image))
            <div class="mt-2">
                <img src="{{ asset('storage/' . $oeuvre->image) }}" alt="Image actuelle de l'œuvre"
                    style="max-height: 200px; border-radius: 8px;">
            </div>
            @endif
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">
                {{ isset($oeuvre) ? 'Mettre à jour' : 'Enregistrer' }}
            </button>
            <a href="{{ route('oeuvre.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection