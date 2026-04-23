<?php

namespace Database\Factories;

use App\Models\Etudiant;
use App\Models\Filiere;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Etudiant>
 */
class EtudiantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom'=> fake()->name(),
            'prenom'=> fake()->name(),
            'email'=> fake()->unique()->safeEmail(),
            'telephone'=> fake()->phoneNumber(),
            'date_naissance'=> fake()->date(),
            'sexe'=> fake()->randomElement(['M' , 'F']),
            'filiere_id'=> function (){
                return Filiere::inRandomOrder()->first()->id;
            },

        ];
    }
}
