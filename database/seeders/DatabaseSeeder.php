<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pressing;
use App\Models\Service;
use App\Models\ServiceItem;
use App\Models\ServiceKilo;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $serviceNames = ['Repassage','Blanchissement','Lavage','Détachage','Nettoyage à sec'];
        
        // Créer 5 utilisateurs
        User::factory(5)->create()->each(function ($user) use ($serviceNames) {

            // Créer 1 pressing pour chaque user, avec coordonnées autour de la zone
            $pressing = Pressing::factory()->for($user)->create([
                'latitude' => 6.1316 + fake()->randomFloat(6, -0.05, 0.05),
                'longitude' => 1.224 + fake()->randomFloat(6, -0.05, 0.05),
            ]);

            // Créer les services fixes pour ce pressing
            foreach ($serviceNames as $name) {
                $service = Service::create([
                    'pressing_id' => $pressing->id,
                    'name' => $name,
                    'description' => fake()->sentence(),
                ]);

                // 2 items pour chaque service
                ServiceItem::factory(2)->for($service)->create();

                // Kilos 1 à 5 avec prix aléatoire
                foreach (range(1, 5) as $kilo) {
                    ServiceKilo::create([
                        'service_id' => $service->id,
                        'kilo'       => $kilo,
                        'price'      => $kilo * rand(1500, 3000),
                    ]);
                }
            }
        });
    }
}
