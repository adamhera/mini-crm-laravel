<?php

namespace Database\Factories;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Lead::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'contact_info' => fake()->unique()->safeEmail(), // Requirement: Contact info [cite: 29]
            'description' => fake()->paragraph(),          // Requirement: Description [cite: 30]
            'assigned_user_id' => null,                   // Leads start unassigned 
            'created_at' => now(),                        // Requirement: Created timestamp [cite: 31]
    
        ];
    }
}
