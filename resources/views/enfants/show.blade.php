{{--
    Carnet de vaccination d'un enfant.
    Affichée par EnfantController@show qui fournit :
      $enfant, $carnet (une ligne par vaccin), $total, $faites, $couverture
    Le parent consulte ; le médecin enregistre, modifie et supprime les vaccinations.
--}}
@extends('layouts.app')
@section('titre', 'Carnet de ' . $enfant->nom)

@section('contenu')
@php
    // Le médecin voit les colonnes et formulaires d'action
    $medecin = auth()->user()->role === 'medecin';

    // Correspondance statut => [couleur Bootstrap, texte affiché]
    $badges = [
        'fait' => ['success', 'Fait'],
        'retard' => ['danger', 'En retard'],
        'venir' => ['warning', 'À venir'],
        'plus_tard' => ['secondary', 'Plus tard'],
    ];
@endphp

{{-- ===== En-tête : nom de l'enfant et boutons d'action ===== --}}
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">Carnet de {{ $enfant->nom }}</h1>
        <p class="text-body-secondary mb-0">Né(e) le {{ $enfant->date_naissance->format('d/m/Y') }}</p>
    </div>

    {{-- d-print-none : ces boutons n'apparaissent pas dans le PDF --}}
    <div class="d-flex gap-2 d-print-none">
        {{-- Export PDF : ouvre la boîte d'impression, puis « Enregistrer au format PDF » --}}
        <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.print()">Exporter en PDF</button>

        {{-- Modification et suppression de l'enfant : réservées au parent --}}
        @if(!$medecin)
            <a class="btn btn-outline-secondary btn-sm" href="{{ route('enfants.edit', $enfant) }}">Modifier</a>
            <form method="POST" action="{{ route('enfants.destroy', $enfant) }}"
                  onsubmit="return confirm('Supprimer cet enfant et tout son carnet ?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger btn-sm">Supprimer</button>
            </form>
        @endif
    </div>
</div>

<div class="card shadow-sm">

    {{-- ===== Barre de progression du taux de couverture ===== --}}
    <div class="card-header">
        <div class="d-flex justify-content-between">
            <span>{{ $faites }} vaccin(s) sur {{ $total }} enregistré(s)</span>
            <strong>{{ $couverture }} %</strong>
        </div>
        <div class="progress mt-2" role="progressbar" aria-label="Taux de couverture"
             aria-valuenow="{{ $couverture }}" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar bg-success" style="width: {{ $couverture }}%"></div>
        </div>
    </div>

    {{-- ===== Tableau du carnet : une ligne par vaccin du calendrier ===== --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Vaccin</th><th>Âge recommandé</th><th>Échéance</th><th>Statut</th><th>Date et lot</th>
                    @if($medecin)<th class="d-print-none">Action</th>@endif
                </tr>
            </thead>
            <tbody>
                @foreach($carnet as $ligne)
                    <tr>
                        <td>{{ $ligne->vaccin->nom }}</td>
                        <td>{{ $ligne->vaccin->age_mois === 0 ? 'Naissance' : $ligne->vaccin->age_mois . ' mois' }}</td>
                        <td>{{ $ligne->echeance->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge text-bg-{{ $badges[$ligne->statut][0] }}">{{ $badges[$ligne->statut][1] }}</span>
                        </td>
                        <td>
                            {{-- Date et lot, seulement si le vaccin a été fait --}}
                            @if($ligne->vaccination)
                                {{ $ligne->vaccination->date_vaccination->format('d/m/Y') }}
                                @if($ligne->vaccination->lot) · lot {{ $ligne->vaccination->lot }} @endif
                            @endif
                        </td>

                        {{-- ===== Actions réservées au médecin ===== --}}
                        @if($medecin)
                            <td class="d-print-none">
                                <div class="d-flex flex-wrap gap-2">

                                    @if($ligne->vaccination)
                                        {{-- Vaccin déjà enregistré : formulaire de MODIFICATION (PUT) --}}
                                        <form method="POST" action="{{ route('vaccinations.update', $ligne->vaccination) }}" class="d-flex gap-2">
                                            @csrf @method('PUT')
                                            <input type="date" name="date_vaccination" class="form-control form-control-sm" required
                                                   max="{{ now()->toDateString() }}"
                                                   value="{{ $ligne->vaccination->date_vaccination->toDateString() }}">
                                            <input name="lot" class="form-control form-control-sm" placeholder="Lot" maxlength="30"
                                                   value="{{ $ligne->vaccination->lot }}">
                                            <button class="btn btn-outline-primary btn-sm">Modifier</button>
                                        </form>

                                        {{-- Formulaire séparé de SUPPRESSION (DELETE), avec confirmation --}}
                                        <form method="POST" action="{{ route('vaccinations.destroy', $ligne->vaccination) }}"
                                              onsubmit="return confirm('Supprimer cette vaccination ?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm">Supprimer</button>
                                        </form>
                                    @else
                                        {{-- Vaccin non enregistré : formulaire d'AJOUT (POST) --}}
                                        <form method="POST" action="{{ route('vaccinations.store', $enfant) }}" class="d-flex gap-2">
                                            @csrf
                                            {{-- Champ caché : identifiant du vaccin concerné --}}
                                            <input type="hidden" name="vaccin_id" value="{{ $ligne->vaccin->id }}">
                                            <input type="date" name="date_vaccination" class="form-control form-control-sm" required
                                                   max="{{ now()->toDateString() }}" value="{{ now()->toDateString() }}">
                                            <input name="lot" class="form-control form-control-sm" placeholder="Lot" maxlength="30">
                                            <button class="btn btn-primary btn-sm">Enregistrer</button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card-footer text-body-secondary small">
        Calendrier de référence : valeurs d'exemple, à remplacer par le calendrier officiel du ministère de la Santé.
    </div>
</div>
@endsection
