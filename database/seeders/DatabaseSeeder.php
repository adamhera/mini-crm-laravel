<?php

namespace Database\Seeders;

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

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // This creates 50 fake leads in your SQLite database instantly 
        // \App\Models\Lead::factory(50)->create();

        // 1. Create a Team [cite: 38]
        $salesTeam = \App\Models\Team::create(['name' => 'Sales Alpha']);

        // 2. Create an Administrator [cite: 21]
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@crm.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'team_id' => null, // Admins don't need to be in a team
        ]);

        // 3. Create a Normal User in the Team [cite: 20, 39]
        // \App\Models\User::factory()->create([
        //     'name' => 'Normal User',
        //     'email' => 'user@crm.com',
        //     'password' => bcrypt('password'),
        //     'role' => 'user',
        //     'team_id' => $salesTeam->id,
        // ]);
        \App\Models\User::factory(3)->create([
        'role' => 'user',
        'team_id' => $salesTeam->id,
        'password' => bcrypt('password'), // Set a standard password for testing
         ]);

        // 4. Create 50 Sample Leads [cite: 34]
        \App\Models\Lead::factory(50)->create();
    }
}
