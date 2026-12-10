{{--
    Formulaire d'un enfant, utilisé pour l'ajout ET la modification.
    $enfant->exists vaut true si l'enfant est déjà enregistré (modification).
--}}
@extends('layouts.app')
@section('titre', $enfant->exists ? 'Modifier l\'enfant' : 'Ajouter un enfant')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h5 mb-0">{{ $enfant->exists ? 'Modifier l\'enfant' : 'Ajouter un enfant' }}</h1>
            </div>
            <div class="card-body">

                {{-- Ajout : POST vers enfants.store / Modification : PUT vers enfants.update --}}
                <form method="POST" class="row g-3"
                      action="{{ $enfant->exists ? route('enfants.update', $enfant) : route('enfants.store') }}">
                    @csrf
                    {{-- Les navigateurs n'envoient que GET et POST : @method simule PUT --}}
                    @if($enfant->exists) @method('PUT') @endif

                    <div class="col-12">
                        <label for="nom" class="form-label">Nom complet</label>
                        {{-- old() : valeur saisie si erreur, sinon valeur actuelle de l'enfant --}}
                        <input id="nom" name="nom" class="form-control" maxlength="60" required
                               value="{{ old('nom', $enfant->nom) }}">
                    </div>

                    <div class="col-12">
                        <label for="date_naissance" class="form-label">Date de naissance</label>
                        {{-- max : empêche de choisir une date future (contrôle aussi fait côté serveur) --}}
                        <input type="date" id="date_naissance" name="date_naissance" class="form-control" required
                               max="{{ now()->toDateString() }}"
                               value="{{ old('date_naissance', optional($enfant->date_naissance)->toDateString()) }}">
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button class="btn btn-primary">Enregistrer</button>
                        <a class="btn btn-outline-secondary" href="{{ route('enfants.index') }}">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
