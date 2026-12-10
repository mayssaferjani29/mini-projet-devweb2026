{{-- Page d'inscription : affichée par AuthController@showRegister, envoyée vers AuthController@register --}}
@extends('layouts.app')
@section('titre', 'Créer un compte')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header"><h1 class="h5 mb-0">Créer un compte</h1></div>
            <div class="card-body">

                {{-- row g-3 : formulaire en grille avec espacement entre les champs --}}
                <form method="POST" action="{{ route('register') }}" class="row g-3">
                    @csrf

                    <div class="col-12">
                        <label for="name" class="form-label">Nom</label>
                        <input id="name" name="name" value="{{ old('name') }}" class="form-control" maxlength="60" required>
                    </div>

                    <div class="col-12">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>

                    {{-- Deux champs côte à côte à partir de 768 px (col-md-6) --}}
                    <div class="col-md-6">
                        <label for="password" class="form-label">Mot de passe (8 caractères minimum)</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    {{-- Le nom « password_confirmation » est reconnu par la règle « confirmed » du contrôleur --}}
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label for="role" class="form-label">Rôle</label>
                        <select id="role" name="role" class="form-select">
                            {{-- @selected conserve le choix si le formulaire est renvoyé avec des erreurs --}}
                            <option value="parent" @selected(old('role') === 'parent')>Parent</option>
                            <option value="medecin" @selected(old('role') === 'medecin')>Médecin ou infirmier</option>
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button class="btn btn-primary">Créer le compte</button>
                        <a class="btn btn-outline-secondary" href="{{ route('login') }}">J'ai déjà un compte</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
