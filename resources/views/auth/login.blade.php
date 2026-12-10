{{-- Page de connexion : affichée par AuthController@showLogin, envoyée vers AuthController@login --}}
@extends('layouts.app')
@section('titre', 'Connexion')

@section('contenu')
{{-- Grille Bootstrap : colonne centrée, pleine largeur sur mobile, plus étroite sur grand écran --}}
<div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header"><h1 class="h5 mb-0">Se connecter</h1></div>
            <div class="card-body">

                <form method="POST" action="{{ route('login') }}" class="row g-3">
                    {{-- Jeton anti-CSRF : obligatoire dans tout formulaire POST Laravel --}}
                    @csrf

                    <div class="col-12">
                        {{-- for="email" relie le label au champ (accessibilité) --}}
                        <label for="email" class="form-label">E-mail</label>
                        {{-- old('email') réaffiche la saisie en cas d'erreur --}}
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button class="btn btn-primary">Se connecter</button>
                        <a class="btn btn-outline-secondary" href="{{ route('register') }}">Créer un compte</a>
                    </div>
                </form>

                <p class="text-body-secondary small mt-3 mb-0">
                    Comptes de démonstration : parent@demo.tn et medecin@demo.tn (mot de passe demo1234).
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
