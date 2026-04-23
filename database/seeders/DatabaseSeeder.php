<?php

namespace Database\Seeders;

use App\Models\Cours;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create();
        Filiere::factory(4)->create();
           Etudiant::factory(50)->create();
           Cours::factory(4)->create();
        
    }
}
