<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    protected $model = Plan::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Basic', 'Pro', 'Enterprise']),
            'price' => fake()->randomElement([350.00, 700.00, 1200.00]),
            'duration_days' => 30,
            'device_limit' => fake()->randomElement([50, 500, 0]),
            'description' => fake()->sentence(),
        ];
    }

    public function basic(): static
    {
        return $this->state(fn () => [
            'name' => 'Basic',
            'price' => 350.00,
            'duration_days' => 30,
            'device_limit' => 50,
            'description' => 'Starter monthly plan with standard dashboard access.',
        ]);
    }

    public function pro(): static
    {
        return $this->state(fn () => [
            'name' => 'Pro',
            'price' => 700.00,
            'duration_days' => 30,
            'device_limit' => 500,
            'description' => 'Advanced monthly plan with analytics and GPS tracking.',
        ]);
    }

    public function enterprise(): static
    {
        return $this->state(fn () => [
            'name' => 'Enterprise',
            'price' => 1200.00,
            'duration_days' => 30,
            'device_limit' => 0,
            'description' => 'Industrial monthly plan with unlimited testing capacity.',
        ]);
    }
}
