{{--
    Tableau de bord : statistiques et liste des enfants.
    Affichée par EnfantController@index qui fournit :
      $lignes     : collection de ['enfant' => ..., 'carnet' => ...]
      $total      : nombre de vaccins du calendrier de référence
      $retards    : nombre total de vaccins en retard
      $couverture : taux de couverture vaccinale en %
--}}
@extends('layouts.app')
@section('titre', 'Tableau de bord')

@section('contenu')

{{-- ===== Trois cartes de statistiques (col-md-4 : trois colonnes sur grand écran, empilées sur mobile) ===== --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="display-6">{{ $lignes->count() }}</div>
            <div class="text-body-secondary">enfant(s) suivi(s)</div>
        </div></div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card shadow-sm h-100"><div class="card-body">
            {{-- Le chiffre devient rouge (text-danger) s'il y a au moins un retard --}}
            <div class="display-6 {{ $retards ? 'text-danger' : '' }}">{{ $retards }}</div>
            <div class="text-body-secondary">vaccin(s) en retard</div>
        </div></div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="display-6">{{ $couverture }} %</div>
            <div class="text-body-secondary">taux de couverture</div>
        </div></div>
    </div>
</div>

{{-- ===== Liste des enfants ===== --}}
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h1 class="h5 mb-0">Enfants</h1>
        {{-- Le bouton d'ajout n'est visible que pour un parent --}}
        @if(auth()->user()->role === 'parent')
            <a class="btn btn-primary btn-sm" href="{{ route('enfants.create') }}">Ajouter un enfant</a>
        @endif
    </div>

    {{-- table-responsive : le tableau défile horizontalement sur petit écran au lieu de déborder --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr><th>Nom</th><th>Date de naissance</th><th>Vaccins faits</th><th>Statut</th><th></th></tr>
            </thead>
            <tbody>
                {{-- @forelse : boucle avec un cas « liste vide » (@empty) --}}
                @forelse($lignes as $l)
                    @php
                        // Calculs d'affichage pour cet enfant
                        $nbRetard = $l['carnet']->where('statut', 'retard')->count();
                        $nbFait = $l['carnet']->where('statut', 'fait')->count();
                    @endphp
                    <tr>
                        <td>{{ $l['enfant']->nom }}</td>
                        <td>{{ $l['enfant']->date_naissance->format('d/m/Y') }}</td>
                        <td>{{ $nbFait }} / {{ $total }}</td>
                        <td>
                            {{-- Badge rouge s'il y a des retards, vert sinon --}}
                            @if($nbRetard)
                                <span class="badge text-bg-danger">{{ $nbRetard }} en retard</span>
                            @else
                                <span class="badge text-bg-success">À jour</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a class="btn btn-outline-primary btn-sm" href="{{ route('enfants.show', $l['enfant']) }}">Ouvrir le carnet</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-body-secondary py-4">Aucun enfant enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
