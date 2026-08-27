<?php

namespace Database\Factories;

use App\Enums\PondStatusEnum;
use App\Models\Pond;
use Illuminate\Database\Eloquent\Factories\Factory;

class PondFactory extends Factory
{
    protected $model = Pond::class;

    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->bothify('PD-###'),
            'name' => $this->faker->words(3, true),
            'location' => $this->faker->address(),
            'latitude' => $this->faker->latitude(-11, 6),
            'longitude' => $this->faker->longitude(95, 141),
            'size' => $this->faker->randomElement(['5x10', '10x10', '10x20', '20x20', 'Custom']),
            'capacity' => $this->faker->numberBetween(1000, 50000),
            'pond_type' => $this->faker->randomElement(['Beton', 'Tanah', 'Tarp', 'Bioflok']),
            'status' => $this->faker->randomElement([
                PondStatusEnum::EMPTY->value,
                PondStatusEnum::ACTIVE->value,
                PondStatusEnum::MAINTENANCE->value,
                PondStatusEnum::BROKEN->value,
            ]),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
