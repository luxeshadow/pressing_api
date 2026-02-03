<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Service;
use App\Models\ServiceKilo;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceKilo>
 */
class ServiceKiloFactory extends Factory
{
    protected $model = ServiceKilo::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    $service = Service::inRandomOrder()->first() ?? Service::factory()->create();

    // Tous les kilos possibles
    $possibleKilos = range(1, 10);

    // Exclure ceux déjà présents pour ce service
    $existingKilos = $service->kilos()->pluck('kilo')->toArray();
    $availableKilos = array_diff($possibleKilos, $existingKilos);

    // Choisir un kilo aléatoire disponible
    $kilo = $availableKilos[array_rand($availableKilos)];

    // Générer un prix basé sur le kilo
    $price = $kilo * $this->faker->numberBetween(1500, 3000);

    return [
        'service_id' => $service->id,
        'kilo' => $kilo,
        'price' => $price,
    ];
}

}
