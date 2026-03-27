<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Petition;
use Database\Factories\PetitionFactory;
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

        // Author::factory(50)->create();
        Petition::factory(50)->create();
    }
}
