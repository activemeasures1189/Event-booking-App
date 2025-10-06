<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'location' => $this->faker->address,
            'starts_at' => $this->faker->dateTimeBetween('+1 days', '+1 month'),
            // 'ends_at' => $this->faker->dateTimeBetween('+1 month', '+2 months'),
            'capacity' => $this->faker->numberBetween(10, 200),
            'organiser_id' => User::factory()->create([
                'type' => 'organiser',
            ])->id,
        ];
    }
}
