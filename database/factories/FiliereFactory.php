<?php

namespace Database\Factories;

use App\Models\Filiere;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Filiere>
 */
class FiliereFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->unique()->randomElement([
            'Informatique de Gestion',
            'Marketing et Communication',
            'Génie Civil',
            'Ressources Humaines',
            'Finance et Comptabilité',
            'Intelligence Artificielle',
            'Droit des Affaires',
            'Hôtellerie et Tourisme'        ]),
        ];
    }
}
