<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        // 10 voitures par catégorie
        $categories = ['Luxe', 'Economique', 'SUV', 'Utilitaire'];

        foreach ($categories as $type) {
            Vehicle::factory()
                ->count(10)
                ->state(['type' => $type])
                ->create();
        }
    }
}
