<?php

namespace Database\Factories;

use App\Models\Cours;
use App\Models\Filiere;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cours>
 */
class CoursFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom'=>fake()->name(),
            'description'=>fake()->sentence(20),
             'filiere_id'=> function (){
                return Filiere::inRandomOrder()->first()->id;
                }
        ];
    }
}
