<?php

namespace Tests\Feature;

use App\Models\StruggleEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StruggleEventTest extends TestCase
{
    use RefreshDatabase;

    private const ENDPOINT = '/api/struggle-events';

    // ── Valid POST ───────────────────────────────────────────────

    public function test_authenticated_user_can_post_a_valid_struggle_event(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(self::ENDPOINT, [
            'screen'        => 'medications.timeslot',
            'event_type'    => 'idle_timeout',
            'trigger_value' => 15000,
        ]);

        $response->assertStatus(201)
                 ->assertJson(['success' => true]);

        $this->assertDatabaseHas('struggle_events', [
            'user_id'       => $user->id,
            'screen'        => 'medications.timeslot',
            'event_type'    => 'idle_timeout',
            'trigger_value' => 15000,
        ]);
    }

    public function test_guest_can_post_a_struggle_event_with_null_user_id(): void
    {
        $response = $this->postJson(self::ENDPOINT, [
            'screen'        => 'appointments.book',
            'event_type'    => 'repeated_error',
            'trigger_value' => 2,
        ]);

        $response->assertStatus(201)
                 ->assertJson(['success' => true]);

        $this->assertDatabaseHas('struggle_events', [
            'user_id'       => null,
            'screen'        => 'appointments.book',
            'event_type'    => 'repeated_error',
            'trigger_value' => 2,
        ]);
    }

    public function test_all_valid_event_types_are_accepted(): void
    {
        $user = User::factory()->create();

        foreach (['repeated_error', 'idle_timeout', 'back_navigation', 'dead_taps', 'rapid_taps'] as $type) {
            $this->actingAs($user)->postJson(self::ENDPOINT, [
                'screen'        => 'medications.timeslot',
                'event_type'    => $type,
                'trigger_value' => 1,
            ])->assertStatus(201);
        }

        $this->assertSame(5, StruggleEvent::where('user_id', $user->id)->count());
    }

    public function test_touch_signal_events_are_stored_with_their_trigger_values(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson(self::ENDPOINT, [
            'screen'        => 'appointments.book',
            'event_type'    => 'dead_taps',
            'trigger_value' => 3,
        ])->assertStatus(201);

        $this->actingAs($user)->postJson(self::ENDPOINT, [
            'screen'        => 'medications.timeslot',
            'event_type'    => 'rapid_taps',
            'trigger_value' => 4,
        ])->assertStatus(201);

        $this->assertDatabaseHas('struggle_events', [
            'user_id'       => $user->id,
            'screen'        => 'appointments.book',
            'event_type'    => 'dead_taps',
            'trigger_value' => 3,
        ]);
        $this->assertDatabaseHas('struggle_events', [
            'user_id'       => $user->id,
            'screen'        => 'medications.timeslot',
            'event_type'    => 'rapid_taps',
            'trigger_value' => 4,
        ]);
    }

    // ── Invalid POST — missing / bad event_type ──────────────────

    public function test_missing_event_type_returns_422(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(self::ENDPOINT, [
            'screen'        => 'medications.timeslot',
            'trigger_value' => 2,
            // event_type intentionally omitted
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['event_type']);

        $this->assertDatabaseCount('struggle_events', 0);
    }

    public function test_invalid_event_type_returns_422(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(self::ENDPOINT, [
            'screen'        => 'medications.timeslot',
            'event_type'    => 'unknown_event_type',
            'trigger_value' => 3,
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['event_type']);

        $this->assertDatabaseCount('struggle_events', 0);
    }

    public function test_missing_screen_returns_422(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(self::ENDPOINT, [
            'event_type'    => 'idle_timeout',
            'trigger_value' => 15000,
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['screen']);
    }

    public function test_non_integer_trigger_value_returns_422(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(self::ENDPOINT, [
            'screen'        => 'medications.timeslot',
            'event_type'    => 'idle_timeout',
            'trigger_value' => 'not-a-number',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['trigger_value']);
    }
}
