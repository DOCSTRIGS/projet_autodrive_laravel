<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    public function definition(): array
    {
        $types = ['Luxe', 'Economique', 'SUV', 'Utilitaire'];

        return [
            'brand'        => $this->faker->randomElement(['Toyota', 'Peugeot', 'Renault', 'Mercedes', 'BMW', 'Audi', 'Hyundai']),
            'model'        => $this->faker->bothify('Modèle ###'),
            'type'         => $this->faker->randomElement($types),
            'price_per_day'=> $this->faker->numberBetween(30, 400),
            'transmission' => $this->faker->randomElement(['Manuelle', 'Automatique']),
            'seats'        => $this->faker->numberBetween(2, 7),
            'available'    => $this->faker->boolean(80),
            'description'  => $this->faker->sentence(8),
            'image'        => 'images/vehicles/default.jpg', // tu pourras mettre une vraie image plus tard
        ];
    }
}
