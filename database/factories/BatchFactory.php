<?php

namespace Database\Factories;

use App\Enums\BatchStatusEnum;
use App\Models\Batch;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Batch> */
class BatchFactory extends Factory
{
    protected $model = Batch::class;

    public function definition(): array
    {
        return [
            'code'       => $this->faker->unique()->bothify('BT-###'),
            'name'       => $this->faker->words(3, true),
            'seed_date'  => $this->faker->date(),
            'total_seed' => $this->faker->numberBetween(1000, 50000),
            'fish_type'  => 'Lele',
            'seed_size'  => $this->faker->randomElement(['3-5 cm', '5-7 cm', '7-9 cm']),
            'supplier'   => $this->faker->company(),
            'seed_price' => $this->faker->randomFloat(2, 100000, 5000000),
            'status'     => $this->faker->randomElement(array_column(BatchStatusEnum::cases(), 'value')),
            'notes'      => $this->faker->optional()->sentence(),
        ];
    }
}
