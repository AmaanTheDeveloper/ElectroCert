<?php

namespace Database\Factories;

use App\Models\product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<product>
 */
class ProductFactory extends Factory
{
    protected $model = product::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'product_id' => 'EC-2026-'.strtoupper(Str::random(4)),
            'name' => fake()->words(3, true),
            'category' => fake()->randomElement([
                'Medical Device (Class IIa)',
                'Industrial Controller',
                'Consumer Electronics',
                'Telecommunications',
            ]),
            'model_number' => strtoupper(fake()->bothify('??-###-???')),
            'manufacturer' => fake()->company(),
            'document_path' => null,
            'status' => fake()->randomElement(['Pending', 'Active', 'Approved']),
        ];
    }
}
