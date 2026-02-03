<?php

namespace Database\Factories;

use App\Models\Service;
use App\Models\Pressing;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition()
    {
        return [
            'pressing_id' => Pressing::factory(),
            'name' => $this->faker->randomElement([
                'Repassage',
                'Blanchissement',
                'Lavage',
                'Détachage',
                'Nettoyage à sec'
            ]),
            'description' => $this->faker->sentence(),
        ];
    }
}