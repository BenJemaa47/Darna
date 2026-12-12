<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RealEstateSeeder extends Seeder
{
    use WithoutModelEvents;

    //
    //  Run the database seeds.
    //
    public function run(): void
    {
        Contract::query()->delete();
        Visit::query()->delete();
        Property::query()->delete();
        User::query()->delete();

        $password = Hash::make('password');

        User::factory()->create([
            'name' => 'Sami Ben Ammar',
            'email' => 'admin@darna.tn',
            'phone' => '+216 20 111 111',
            'role' => 'admin',
            'password' => $password,
        ]);

        $ownerNames = ['Khaled Ben Salem', 'Rim Trabelsi', 'Mohamed Jaziri', 'Nadia Ayari', 'Youssef Hammami'];
        $owners = collect($ownerNames)->map(fn (string $name, int $index) => User::factory()->create([
            'name' => $name,
            'email' => 'owner'.($index + 1).'@darna.tn',
            'phone' => '+216 '.fake()->numerify('## ### ###'),
            'role' => 'owner',
            'password' => $password,
        ]));

        $clientNames = [
            'Amine Kallel', 'Ines Gharbi', 'Walid Mansouri', 'Salma Dridi', 'Omar Chaabane',
            'Meriem Sassi', 'Nizar Hachicha', 'Leila Bouazizi', 'Hatem Msaadi', 'Farah Belhadj',
        ];
        $clients = collect($clientNames)->map(fn (string $name, int $index) => User::factory()->create([
            'name' => $name,
            'email' => 'client'.($index + 1).'@darna.tn',
            'phone' => '+216 '.fake()->numerify('## ### ###'),
            'role' => 'client',
            'password' => $password,
        ]));

        $properties = collect();
        foreach (range(1, 20) as $number) {
            $properties->push(Property::factory()->create([
                'owner_id' => $owners->random()->id,
            ]));
        }

        foreach (range(1, 15) as $number) {
            Visit::factory()->create([
                'property_id' => $properties->random()->id,
                'client_id' => $clients->random()->id,
                'visit_date' => fake()->dateTimeBetween('-20 days', '+60 days'),
            ]);
        }

        foreach (range(1, 10) as $number) {
            $property = $properties->random();
            $contractType = $property->transaction_type;
            $status = $number <= 6 ? 'approved' : fake()->randomElement(['signed', 'cancelled']);

            Contract::factory()->create([
                'property_id' => $property->id,
                'owner_id' => $property->owner_id,
                'created_by' => $property->owner_id,
                'client_id' => $clients->random()->id,
                'contract_type' => $contractType,
                'status' => $status,
                'amount' => $property->price,
                'start_date' => fake()->dateTimeBetween('-2 years', '-1 month'),
                'end_date' => $contractType === 'rent' ? fake()->dateTimeBetween('now', '+2 years') : null,
            ]);
        }
    }
}
