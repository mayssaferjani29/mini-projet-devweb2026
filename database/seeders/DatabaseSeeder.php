<?php

namespace Database\Seeders;

use App\Models\Enfant;
use App\Models\User;
use App\Models\Vaccin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Données initiales : calendrier vaccinal de référence et comptes de démonstration.
 * Commande : php artisan db:seed (peut être relancée sans créer de doublons).
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Calendrier de référence : [nom, âge recommandé en mois] ---
        // Valeurs d'exemple : à remplacer par le calendrier officiel du ministère de la Santé.
        $vaccins = [
            ['BCG', 0],
            ['Hépatite B (naissance)', 0],
            ['Hexavalent, dose 1', 2],
            ['Hexavalent, dose 2', 3],
            ['Hexavalent, dose 3', 4],
            ['ROR, dose 1', 12],
            ['ROR, dose 2', 18],
        ];
        foreach ($vaccins as [$nom, $age]) {
            // firstOrCreate : n'ajoute le vaccin que s'il n'existe pas déjà
            Vaccin::firstOrCreate(['nom' => $nom], ['age_mois' => $age]);
        }

        // --- Comptes de démonstration (mot de passe : demo1234) ---
        $parent = $this->compte('Parent Démo', 'parent@demo.tn', 'parent');
        $this->compte('Dr Démo', 'medecin@demo.tn', 'medecin');

        // --- Un enfant de démonstration, né il y a 5 mois ---
        Enfant::firstOrCreate(
            ['user_id' => $parent->id, 'nom' => 'Yassine Démo'],
            ['date_naissance' => now()->subMonths(5)->toDateString()]
        );
    }

    /** Crée ou met à jour un compte utilisateur avec mot de passe haché. */
    private function compte(string $nom, string $email, string $role): User
    {
        $u = User::where('email', $email)->first() ?? new User();
        $u->forceFill([
            'name' => $nom,
            'email' => $email,
            'password' => Hash::make('demo1234'),
            'role' => $role,
        ])->save();
        return $u;
    }
}
