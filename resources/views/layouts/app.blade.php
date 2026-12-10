{{--
    ============================================================
    Gabarit principal (layout) de l'application CarnetVax
    ------------------------------------------------------------
    Toutes les pages « étendent » ce fichier avec @extends('layouts.app').
    Elles remplissent deux zones :
      - @section('titre')   : titre de l'onglet du navigateur
      - @section('contenu') : contenu principal de la page
    Bootstrap 5.3.3 est installé en local (public/vendor/bootstrap),
    ce qui évite toute dépendance à Internet pendant la démonstration.
    ============================================================
--}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    {{-- Indispensable pour le responsive : adapte la page à la largeur de l'écran --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'CarnetVax') – CarnetVax</title>

    {{-- Feuille de style Bootstrap (asset() génère l'URL du dossier public/) --}}
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

{{-- ===== Barre de navigation (navbar Bootstrap, repliable sur mobile) ===== --}}
{{-- d-print-none : masque l'élément à l'impression, donc absent du PDF exporté --}}
<nav class="navbar navbar-expand-md bg-dark d-print-none" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('enfants.index') }}">CarnetVax</a>

        {{-- Bouton « hamburger » affiché uniquement sur petit écran --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Afficher ou masquer le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav me-auto">
                {{-- @auth : affiche ce bloc seulement si l'utilisateur est connecté --}}
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('enfants.index') }}">Tableau de bord</a></li>
                    {{-- Seul le parent peut ajouter un enfant --}}
                    @if(auth()->user()->role === 'parent')
                        <li class="nav-item"><a class="nav-link" href="{{ route('enfants.create') }}">Ajouter un enfant</a></li>
                    @endif
                @endauth
            </ul>

            @auth
                {{-- Nom et rôle de l'utilisateur connecté ({{ }} échappe le texte : protection XSS) --}}
                <span class="navbar-text me-3">{{ auth()->user()->name }}
                    <span class="badge text-bg-info">{{ auth()->user()->role === 'parent' ? 'Parent' : 'Médecin' }}</span>
                </span>
                {{-- La déconnexion utilise POST + @csrf (jeton anti-CSRF) --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Se déconnecter</button>
                </form>
            @endauth
        </div>
    </div>
</nav>

{{-- ===== Contenu de la page ===== --}}
<main class="container py-4">

    {{-- Message de succès (envoyé par les contrôleurs avec ->with('succes', ...)) --}}
    @if(session('succes'))
        <div class="alert alert-success d-print-none">{{ session('succes') }}</div>
    @endif

    {{-- Erreurs de validation : $errors est fourni automatiquement par Laravel --}}
    @if($errors->any())
        <div class="alert alert-danger d-print-none">
            <ul class="mb-0">
                @foreach($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Zone remplie par chaque page --}}
    @yield('contenu')
</main>

<footer class="text-center text-body-secondary py-3 d-print-none">
    Mini-projet Développement Web · ISTMT
</footer>

{{-- JavaScript de Bootstrap (nécessaire au menu repliable), placé en fin de page --}}
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
