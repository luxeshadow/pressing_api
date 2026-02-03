<?php

namespace Database\Factories;

use App\Models\Pressing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pressing>
 */
class PressingFactory extends Factory
{
    protected $model = Pressing::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */


public function definition(): array
{
    // Coordonnées centrales
    $baseLat = 6.1316;
    $baseLng = 1.224;

    // Générer un léger écart aléatoire autour de ce point
    $latitude = $baseLat + $this->faker->randomFloat(6, -0.05, 0.05); // ~5 km
    $longitude = $baseLng + $this->faker->randomFloat(6, -0.05, 0.05);

    return [
        'user_id' => User::factory(),
        'name' => $this->faker->company(),
        'image' => $this->faker->imageUrl(400, 300, 'business'),
        'city' => $this->faker->city(),
        'region' => $this->faker->state(),
        'latitude' => $latitude,
        'longitude' => $longitude,
        'description' => $this->faker->paragraph(),
        'primary_phone' => $this->faker->phoneNumber(),
        'secondary_phone' => $this->faker->optional()->phoneNumber(),
        'email' => $this->faker->unique()->safeEmail(),
    ];
}

}
