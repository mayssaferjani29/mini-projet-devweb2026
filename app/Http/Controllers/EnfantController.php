<?php

namespace App\Http\Controllers;

use App\Models\Enfant;
use App\Models\Vaccin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Gestion des enfants (CRUD) et affichage du carnet.
 *
 * Règles d'accès :
 *  - le parent voit, ajoute, modifie et supprime uniquement SES enfants ;
 *  - le médecin consulte tous les carnets mais ne modifie pas les enfants.
 */
class EnfantController extends Controller
{
    /** Messages d'erreur de validation en français. */
    private array $messages = [
        'required' => 'Ce champ est obligatoire.',
        'nom.min' => 'Le nom doit contenir au moins 2 caractères.',
        'date' => 'Date invalide.',
        'before_or_equal' => 'La date de naissance ne peut pas être dans le futur.',
    ];

    /**
     * Contrôle d'accès en lecture : un parent ne peut ouvrir que le carnet de ses enfants.
     * Sinon, erreur 403 (accès refusé).
     */
    private function autoriserLecture(Enfant $enfant): void
    {
        if (Auth::user()->role === 'parent' && $enfant->user_id !== Auth::id()) {
            abort(403, 'Accès refusé.');
        }
    }

    /** Contrôle d'accès en écriture : réservé au parent propriétaire de l'enfant. */
    private function autoriserParent(Enfant $enfant): void
    {
        abort_unless(Auth::user()->role === 'parent' && $enfant->user_id === Auth::id(), 403, 'Accès refusé.');
    }

    /** READ (liste) : tableau de bord avec statistiques. */
    public function index()
    {
        // Le parent ne charge que ses enfants ; le médecin les charge tous
        $requete = Auth::user()->role === 'parent'
            ? Enfant::where('user_id', Auth::id())
            : Enfant::query();

        // Pour chaque enfant, on calcule son carnet (statut de chaque vaccin)
        $lignes = $requete->orderBy('nom')->get()->map(fn ($e) => [
            'enfant' => $e,
            'carnet' => $e->carnet(),
        ]);

        // Statistiques du tableau de bord
        $total = Vaccin::count();
        $retards = $lignes->sum(fn ($l) => $l['carnet']->where('statut', 'retard')->count());
        $faites = $lignes->sum(fn ($l) => $l['carnet']->where('statut', 'fait')->count());
        $couverture = ($lignes->count() && $total) ? round(100 * $faites / ($lignes->count() * $total)) : 0;

        return view('enfants.index', compact('lignes', 'total', 'retards', 'couverture'));
    }

    /** Affiche le formulaire d'ajout (réservé au parent). */
    public function create()
    {
        abort_unless(Auth::user()->role === 'parent', 403, 'Réservé aux parents.');
        return view('enfants.form', ['enfant' => new Enfant()]);
    }

    /** CREATE : enregistre un nouvel enfant. */
    public function store(Request $request)
    {
        abort_unless(Auth::user()->role === 'parent', 403, 'Réservé aux parents.');

        // Validation des entrées (date de naissance dans le passé uniquement)
        $d = $request->validate([
            'nom' => 'required|string|min:2|max:60',
            'date_naissance' => 'required|date|before_or_equal:today',
        ], $this->messages);

        // user_id vient de la session, jamais du formulaire (impossible à falsifier)
        $enfant = Enfant::create($d + ['user_id' => Auth::id()]);

        return redirect()->route('enfants.show', $enfant)->with('succes', 'Enfant ajouté.');
    }

    /** READ (détail) : carnet complet d'un enfant. */
    public function show(Enfant $enfant)
    {
        $this->autoriserLecture($enfant);

        // $carnet : une ligne par vaccin avec échéance et statut calculés
        $carnet = $enfant->carnet();
        $total = $carnet->count();
        $faites = $carnet->where('statut', 'fait')->count();
        $couverture = $total ? round(100 * $faites / $total) : 0;

        return view('enfants.show', compact('enfant', 'carnet', 'total', 'faites', 'couverture'));
    }

    /** Affiche le formulaire de modification. */
    public function edit(Enfant $enfant)
    {
        $this->autoriserParent($enfant);
        return view('enfants.form', compact('enfant'));
    }

    /** UPDATE : enregistre les modifications d'un enfant. */
    public function update(Request $request, Enfant $enfant)
    {
        $this->autoriserParent($enfant);

        $d = $request->validate([
            'nom' => 'required|string|min:2|max:60',
            'date_naissance' => 'required|date|before_or_equal:today',
        ], $this->messages);

        $enfant->update($d);

        return redirect()->route('enfants.show', $enfant)->with('succes', 'Enfant modifié.');
    }

    /** DELETE : supprime un enfant (ses vaccinations sont supprimées en cascade par la base). */
    public function destroy(Enfant $enfant)
    {
        $this->autoriserParent($enfant);
        $enfant->delete();

        return redirect()->route('enfants.index')->with('succes', 'Enfant supprimé.');
    }
}
