<?php

namespace Database\Factories;

use App\Enums\NotificationTypeEnum;
use App\Models\Batch;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    protected $model = Notification::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'batch_id' => Batch::factory(),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->sentence(),
            'type' => $this->faker->randomElement(array_column(NotificationTypeEnum::cases(), 'value')),
            'is_read' => false,
            'read_at' => null,
        ];
    }

    public function read(): self
    {
        return $this->state(fn () => [
            'is_read' => true,
            'read_at' => now(),
        ]);
    }
}
