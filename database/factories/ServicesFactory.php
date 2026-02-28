<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Services>
 */
class ServicesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    
    public function definition(): array
    {
        return [
            'nom' => $this->faker->randomElement([
                'Lavage extérieur',
                'Lavage intérieur',
                'Lavage complet',
                'Polissage',
                'Nettoyage moteur'
            ]),
            'description' => $this->faker->sentence(),
            'prix' => $this->faker->numberBetween(50, 300),
            'statut' => 'disponible',
        ];
    }
}
