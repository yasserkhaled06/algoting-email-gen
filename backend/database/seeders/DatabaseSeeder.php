<?php

namespace Database\Seeders;

use App\Models\Lead;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Créer l'admin par défaut
        $admin = User::create([
            'name'     => 'Administrateur Antigravity',
            'email'    => 'admin@antigravity.fr',
            'password' => Hash::make('secret123'),
            'role'     => 'admin',
            'locale'   => 'fr',
        ]);

        // Créer un agent de démonstration
        $agent = User::create([
            'name'     => 'Jean Agent',
            'email'    => 'agent@antigravity.fr',
            'password' => Hash::make('secret123'),
            'role'     => 'agent',
            'locale'   => 'fr',
        ]);

        // Créer les templates d'emails
        $this->call(EmailTemplateSeeder::class);

        // Créer quelques leads de test
        Lead::factory(10)->create([
            'created_by' => $agent->id,
        ]);
        
        Lead::factory(5)->create([
            'created_by' => $admin->id,
            'status'     => 'nouveau',
        ]);
    }
}
