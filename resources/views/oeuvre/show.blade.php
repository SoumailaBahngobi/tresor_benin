@extends('layouts.app')

@section('content')
<div class="container mt-5">
  <h1 class="my-4">Détails de l'œuvre</h1>
  <div class="card shadow-lg">
    <div class="row g-0">
      <div class="col-md-4">
        <img src="{{ asset('storage/' . $oeuvre->image) }}" class="img-fluid rounded-start" alt="Image de l'œuvre">
      </div>
      <div class="col-md-8">
        <div class="card-body">
          <h2 class="card-title"><strong>{{ $oeuvre->nom }}</strong></h2>
          <p class="card-text">
            {{ $oeuvre->description }}
          </p>
          <hr>
          <p class="card-text">
            <strong>Année :</strong> {{ $oeuvre->annee }}
          </p>
          <p class="card-text">
            <strong>Catégorie :</strong> {{ $oeuvre->categorie->nomCategorie ?? 'Non spécifiée' }}
            <br>
            <strong>Artiste :</strong> {{ $oeuvre->artiste->nom ?? 'Non spécifié' }} {{ $oeuvre->artiste->prenom ?? ''
            }}
          </p>
          <p class="card-text">
            <small class="text-muted">Créé le : {{ $oeuvre->created_at->format('d-m-Y') }}</small>
          </p>
        </div>
      </div>
    </div>
  </div>
  <div class="mt-4">
    <a href="{{ route('oeuvre.index') }}" class="btn btn-secondary">Retour à la liste</a>
  </div>
</div>
@endsection