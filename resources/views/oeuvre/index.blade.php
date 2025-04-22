@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Liste des Oeuvres</h1>
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('oeuvre.create') }}" class="btn btn-primary">Ajouter une Oeuvre</a>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Oeuvre</th>
                            <th>Auteur</th>
                            <th>Année</th>
                            <th>Catégorie</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="card_oeuvre">
                        @forelse ($oeuvres as $oeuvre)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="ms-3">
                                        <p class="fw-bold mb-1">{{ $oeuvre->nom }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($oeuvre->artiste)
                                <p class="fw-normal mb-1">{{ $oeuvre->artiste->nom }} {{ $oeuvre->artiste->prenom }}</p>
                                @else
                                <p class="fw-normal mb-1">Artiste inconnu</p>
                                @endif
                            </td>
                            <td>
                                <p class="fw-normal mb-1">{{ $oeuvre->annee }}</p>
                            </td>
                            <td>
                                @if ($oeuvre->categorie)
                                <p class="fw-normal mb-1">{{ $oeuvre->categorie->nomCategorie }}</p>
                                @else
                                <p class="fw-normal mb-1">Catégorie inconnue</p>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('oeuvre.show', $oeuvre->idOeuvre) }}"
                                        class="btn btn-outline-info btn-sm m-0"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('oeuvre.edit', $oeuvre->idOeuvre) }}"
                                        class="btn btn-warning btn-sm m-0"><i class="bi bi-pencil-fill"></i></a>
                                    <form action="{{ route('oeuvre.destroy', $oeuvre->idOeuvre) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm m-0"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette oeuvre ?')"><i
                                                class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                <div class="d-flex align-items-center justify-content-center">
                                    Aucune oeuvre disponible.
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection