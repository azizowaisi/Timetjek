<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimeEntryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_list_time_entries(): void
    {
        $response = $this->getJson('/api/time-entries');

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_list_empty_time_entries(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/api/time-entries');

        $response->assertStatus(200);
        $response->assertJsonCount(0);
    }

    public function test_authenticated_user_can_list_own_time_entries(): void
    {
        $user = User::factory()->create();
        TimeEntry::factory()->count(2)->for($user)->create();

        $response = $this->actingAs($user)->getJson('/api/time-entries');

        $response->assertStatus(200);
        $response->assertJsonCount(2);
    }

    public function test_authenticated_user_can_clock_in(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/time-entries/clock-in', []);

        $response->assertStatus(201);
        $response->assertJsonStructure(['id', 'user_id', 'clock_in', 'clock_out', 'created_at']);
        $response->assertJsonPath('clock_out', null);

        $this->assertDatabaseHas('time_entries', [
            'user_id' => $user->id,
            'clock_out' => null,
        ]);
    }

    public function test_clock_in_twice_without_clock_out_returns_422(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->postJson('/api/time-entries/clock-in', []);

        $response = $this->actingAs($user)->postJson('/api/time-entries/clock-in', []);

        $response->assertStatus(422);
        $response->assertJsonFragment(['message' => 'You already have an active clock-in. Clock out first.']);
    }
}
