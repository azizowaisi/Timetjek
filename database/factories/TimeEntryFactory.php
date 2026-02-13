<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TimeEntry>
 */
class TimeEntryFactory extends Factory
{
    protected $model = TimeEntry::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $clockIn = fake()->dateTimeBetween('-30 days', 'now');
        $clockOut = fake()->optional(0.8)->dateTimeBetween($clockIn, 'now');

        return [
            'user_id' => User::factory(),
            'clock_in' => $clockIn,
            'clock_out' => $clockOut,
            'gps_lat' => fake()->optional(0.3)->latitude(),
            'gps_lng' => fake()->optional(0.3)->longitude(),
            'note' => fake()->optional(0.2)->sentence(),
        ];
    }

    /** Open entry (no clock_out). */
    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'clock_out' => null,
        ]);
    }
}
