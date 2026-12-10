<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Enfant suivi (table « enfants »).
 * Un parent (User) possède plusieurs enfants ; un enfant a plusieurs vaccinations.
 */
class Enfant extends Model
{
    protected $fillable = ['user_id', 'nom', 'date_naissance'];

    protected $casts = ['date_naissance' => 'date'];

    /** Le parent de l'enfant (relation N-1). */
    public function parent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Les vaccinations déjà réalisées (relation 1-N). */
    public function vaccinations()
    {
        return $this->hasMany(Vaccination::class);
    }

    /**
     * Construit le carnet : une ligne par vaccin du calendrier de référence.
     *
     * Pour chaque vaccin :
     *  - échéance = date de naissance + âge recommandé (en mois) ;
     *  - statut :
     *      fait      : une vaccination est enregistrée ;
     *      retard    : échéance dépassée et vaccin non fait ;
     *      venir     : échéance dans les 30 prochains jours ;
     *      plus_tard : échéance plus lointaine.
     */
    public function carnet()
    {
        // Vaccinations déjà faites, indexées par identifiant de vaccin pour un accès direct
        $faites = $this->vaccinations()->get()->keyBy('vaccin_id');

        return Vaccin::orderBy('age_mois')->orderBy('id')->get()->map(function ($vaccin) use ($faites) {
            $echeance = $this->date_naissance->copy()->addMonths($vaccin->age_mois);
            $vaccination = $faites->get($vaccin->id);

            if ($vaccination) {
                $statut = 'fait';
            } elseif ($echeance->lt(today())) {
                $statut = 'retard';
            } elseif ($echeance->lte(today()->addDays(30))) {
                $statut = 'venir';
            } else {
                $statut = 'plus_tard';
            }

            return (object) [
                'vaccin' => $vaccin,
                'echeance' => $echeance,
                'statut' => $statut,
                'vaccination' => $vaccination,
            ];
        });
    }
}
