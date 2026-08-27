<?php

namespace Database\Factories;

use App\Enums\FeedingSessionEnum;
use App\Models\Batch;
use App\Models\Feeding;
use App\Models\Pond;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Feeding> */
class FeedingFactory extends Factory
{
    protected $model = Feeding::class;

    public function definition(): array
    {
        return [
            'batch_id'     => Batch::factory(),
            'pond_id'      => Pond::factory(),
            'user_id'      => User::factory(),
            'feeding_date' => $this->faker->date(),
            'feeding_time' => $this->faker->time('H:i'),
            'session'      => $this->faker->randomElement(array_column(FeedingSessionEnum::cases(), 'value')),
            'feed_qty_kg'  => $this->faker->randomFloat(2, 1, 100),
            'photo_url'    => $this->faker->optional()->imageUrl(),
            'latitude'     => $this->faker->latitude(-11, 6),
            'longitude'    => $this->faker->longitude(95, 141),
            'notes'        => $this->faker->optional()->sentence(),
        ];
    }
}
