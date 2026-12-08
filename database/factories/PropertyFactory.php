<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cities = ['Tunis', 'Sousse', 'Hammamet', 'Sfax', 'Nabeul', 'Djerba', 'Bizerte', 'Monastir'];
        $city = fake()->randomElement($cities);
        $type = fake()->randomElement(['apartment', 'house', 'villa', 'land', 'commercial']);
        $transactionType = fake()->randomElement(['sale', 'rent']);

        return [
            'owner_id' => User::factory()->state(['role' => 'owner']),
            'title' => fake()->randomElement(['Appartement lumineux', 'Villa moderne', 'Maison familiale', 'Terrain construit', 'Local commercial']).' à '.$city,
            'description' => 'Bien immobilier situé à '.$city.' avec des finitions soignées, facile d’accès et proche des commodités.',
            'type' => $type,
            'transaction_type' => $transactionType,
            'price' => $transactionType === 'rent' ? fake()->numberBetween(700, 4500) : fake()->numberBetween(90000, 950000),
            'surface' => fake()->randomFloat(2, 45, 500),
            'address' => fake()->numberBetween(1, 180).' rue de la République',
            'city' => $city,
            'bedrooms' => in_array($type, ['land', 'commercial'], true) ? null : fake()->numberBetween(1, 6),
            'bathrooms' => in_array($type, ['land', 'commercial'], true) ? null : fake()->numberBetween(1, 4),
            'status' => fake()->randomElement(['available', 'available', 'available', 'rented', 'sold']),
        ];
    }
}
