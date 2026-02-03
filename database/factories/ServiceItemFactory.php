<?php

namespace Database\Factories;

use App\Models\ServiceItem;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceItem>
 */
class ServiceItemFactory extends Factory
{
    protected $model = ServiceItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_id' => Service::factory(), // crée automatiquement un service si nécessaire
            'name' => $this->faker->randomElement([
                'Robe de mariage',
                'Rideau',
                'Chemise',
                'Pantalon',
                'Veste'
            ]),
            'price' => $this->faker->numberBetween(1000, 20000), // prix spécifique
            'excluded_from_kilo' => true, // toujours une exception
        ];
    }
}
