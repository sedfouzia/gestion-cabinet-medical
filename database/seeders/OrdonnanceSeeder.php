<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\Ordonnance;
use Illuminate\Database\Seeder;

class OrdonnanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Create patient if not exists
        $patient = Patient::firstOrCreate(
            ['email' => 'jean.dupont@example.com'],
            [
                'nom'             => 'Dupont',
                'prenom'          => 'Jean',
                'date_naissance'  => '1985-03-15',
                'sexe'            => 'Homme',
                'telephone'       => '0612345678',
                'adresse'         => '123 Rue de la Paix, Tanger',
                'groupe_sanguin'  => 'O+',
            ]
        );

        // Create ordonnance with medicines
        Ordonnance::create([
            'patient_id' => $patient->id,
            'date'       => now(),
            'diagnostic' => 'Grippe saisonnière',
            'medicaments' => [
                [
                    'nom'       => 'Paracétamol',
                    'dose'      => '500mg',
                    'frequence' => '3x par jour',
                    'duree'     => '5 jours',
                ],
                [
                    'nom'       => 'Amoxicilline',
                    'dose'      => '1000mg',
                    'frequence' => '2x par jour',
                    'duree'     => '7 jours',
                ],
                [
                    'nom'       => 'Vitamine C',
                    'dose'      => '1000mg',
                    'frequence' => '1x par jour',
                    'duree'     => '10 jours',
                ],
            ],
            'notes' => 'Repos recommandé. Boire beaucoup d\'eau. Revenir en consultation si symptômes persistent après 1 semaine.',
        ]);
    }
}
