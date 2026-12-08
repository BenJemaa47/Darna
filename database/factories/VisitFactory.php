<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Visit>
 */
class VisitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'client_id' => User::factory()->state(['role' => 'client']),
            'visit_date' => fake()->dateTimeBetween('-30 days', '+60 days'),
            'status' => fake()->randomElement(['pending', 'accepted', 'rejected', 'completed', 'cancelled']),
            'notes' => fake()->optional(0.65)->randomElement([
                'Souhaite visiter en fin de matinée.',
                'Disponible le week-end uniquement.',
                'Demande d’information sur les frais annexes.',
                'Accompagné par un membre de sa famille.',
            ]),
        ];
    }
}
