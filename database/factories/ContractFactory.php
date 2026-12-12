<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contract>
 */
class ContractFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['draft', 'pending', 'approved', 'rejected', 'signed', 'cancelled']);
        $contractType = fake()->randomElement(['rent', 'sale']);
        $startDate = fake()->dateTimeBetween('-3 years', '-1 month');

        return [
            'property_id' => Property::factory(),
            'owner_id' => null,
            'created_by' => null,
            'client_id' => User::factory()->state(['role' => 'client']),
            'contract_type' => $contractType,
            'start_date' => $startDate,
            'end_date' => $contractType === 'rent'
                ? fake()->dateTimeBetween($startDate, '+2 years')
                : null,
            'amount' => $contractType === 'rent' ? fake()->numberBetween(700, 4500) : fake()->numberBetween(90000, 950000),
            'status' => $status,
        ];
    }
}
