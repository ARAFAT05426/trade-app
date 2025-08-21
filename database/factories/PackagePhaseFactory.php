<?php

namespace Database\Factories;

use App\Models\Package;
use App\Models\PackagePhase;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PackagePhase>
 */
class PackagePhaseFactory extends Factory
{
    protected $model = PackagePhase::class;

    public function definition(): array
    {
        return [
            'package_id' => Package::factory(), // Creates a package if not provided
            'phase_number' => $this->faker->numberBetween(1, 3),
            'phase_label'  => $this->faker->randomElement(['Phase 1', 'Phase 2', 'Funded']),

            // Limits / rules
            'time_limit_unlimited' => $this->faker->boolean(),
            'time_limit_days'      => $this->faker->optional()->numberBetween(10, 60),

            'max_daily_loss_percent'   => $this->faker->randomFloat(2, 1, 5),   // 1–5%
            'max_overall_loss_percent' => $this->faker->randomFloat(2, 5, 15),  // 5–15%
            'profit_target_percent'    => $this->faker->randomFloat(2, 5, 15),  // 5–15%
            'profit_share_percent'     => $this->faker->optional()->randomFloat(2, 50, 90), // 50–90%

            'leverage'              => '1:' . $this->faker->randomElement([50, 100, 200, 500]),
            'reset_discount_percent' => $this->faker->optional()->randomFloat(2, 5, 30),

            // One-time fee
            'one_time_fee_type'  => $this->faker->randomElement(['fixed', 'refund', 'none']),
            'one_time_fee_cents' => $this->faker->optional()->numberBetween(5000, 50000),

            // Flexible JSON
            'attributes' => json_encode([
                'scaling_plan'       => $this->faker->boolean(),
                'max_open_positions' => $this->faker->numberBetween(1, 10),
            ]),
        ];
    }
}
