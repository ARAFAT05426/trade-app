<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Package;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Package>
 */
class PackageFactory extends Factory
{
    protected $model = Package::class;

    public function definition(): array
    {
        return [
            // Admin controls
            'sort_order' => $this->faker->numberBetween(0, 20),
            'status'     => $this->faker->randomElement(['active', 'inactive']),

            // Core package info
            'program_type'     => $this->faker->randomElement(['No Challenge', 'Evaluation', 'Instant Funding']),
            'label'            => '$' . number_format($this->faker->randomElement([5000, 10000, 25000, 50000, 100000])),
            'starting_balance' => $this->faker->randomElement([5000, 10000, 25000, 50000, 100000]),

            // Default leverage / discount
            'leverage'              => '1:' . $this->faker->randomElement([50, 100, 200, 500]),
            'reset_discount_percent' => $this->faker->optional()->randomFloat(2, 5, 50),

            // Flexible settings
            'rules' => json_encode([
                'consistency_bps' => $this->faker->numberBetween(1000, 3000),
                'news_trading'    => $this->faker->boolean(),
                'max_open_trades' => $this->faker->numberBetween(1, 10),
            ]),
        ];
    }
}
