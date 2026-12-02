<?php

namespace Database\Factories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'photo_path' => null,
            'price_normal' => $this->faker->numberBetween(50000, 200000),
            'price_promo' => $this->faker->optional()->numberBetween(30000, 150000),
            'quota' => $this->faker->numberBetween(20, 100),
            'is_active' => true,
        ];
    }
}
