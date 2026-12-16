<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Formation;

class FormationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Formation::create(['titre' => 'Initiation à l\'informatique', 'duree' => 8, 'salle' => 'A1']);
        Formation::create(['titre' => 'Développement web avec PHP', 'duree' => 16, 'salle' => 'B2']);
        Formation::create(['titre' => 'Découverte de Laravel', 'duree' => 12, 'salle' => 'C1']);
        Formation::create(['titre' => 'Excel pour débutants', 'duree' => 10, 'salle' => 'B3']);
    }
}