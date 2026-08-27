<?php

namespace Database\Factories;

use App\Models\Batch;
use App\Models\Harvest;
use App\Models\Pond;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Harvest> */
class HarvestFactory extends Factory
{
    protected $model = Harvest::class;

    public function definition(): array
    {
        return [
            'code' => 'HVT-' . fake()->unique()->numberBetween(1000, 9999),
            'batch_id' => Batch::factory(),
            'pond_id'  => Pond::factory(),
            'user_id'  => User::factory(),
            'harvest_date' => fake()->date(),
            'harvest_qty_kg' => fake()->randomFloat(2, 10, 500),
            'price_per_kg' => fake()->randomFloat(2, 15000, 50000),
            'total_sales' => fake()->randomFloat(2, 100000, 5000000),
            'photo_url' => null, // legacy single photo - will be populated on upload
            'photos' => null, // multi-photo array
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
