<?php

namespace Database\Factories;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lead>
 */
class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name'  => fake()->lastName(),
            'email'      => fake()->unique()->safeEmail(),
            'phone'      => fake()->phoneNumber(),
            'source'     => fake()->randomElement(['Site Web', 'Recommandation', 'Facebook', 'Appel Direct']),
            'status'     => fake()->randomElement(['nouveau', 'contacté', 'intéressé']),
            'notes'      => fake()->paragraph(),
            'consent_email' => true,
            'created_by' => User::factory(),
        ];
    }
}
