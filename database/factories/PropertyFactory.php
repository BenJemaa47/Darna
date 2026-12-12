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
        $cities = [
            'Tunis' => [36.8065, 10.1815],
            'Sousse' => [35.8254, 10.63699],
            'Hammamet' => [36.4000, 10.6167],
            'Sfax' => [34.7406, 10.7603],
            'Nabeul' => [36.4511, 10.7358],
            'Djerba' => [33.8076, 10.8451],
            'Bizerte' => [37.2744, 9.8739],
            'Monastir' => [35.7771, 10.8267],
        ];
        $city = fake()->randomElement(array_keys($cities));
        [$latitude, $longitude] = $cities[$city];
        $latitude = fake()->randomFloat(7, $latitude - 0.035, $latitude + 0.035);
        $longitude = fake()->randomFloat(7, $longitude - 0.035, $longitude + 0.035);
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
            'postal_code' => fake()->numerify('####'),
            'latitude' => $latitude,
            'longitude' => $longitude,
            'bedrooms' => in_array($type, ['land', 'commercial'], true) ? null : fake()->numberBetween(1, 6),
            'bathrooms' => in_array($type, ['land', 'commercial'], true) ? null : fake()->numberBetween(1, 4),
            'status' => fake()->randomElement(['available', 'available', 'available', 'rented', 'sold']),
            'views' => fake()->numberBetween(0, 500),
        ];
    }
}
