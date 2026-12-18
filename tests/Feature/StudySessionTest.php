<?php

namespace Tests\Feature;

use App\Models\StruggleEvent;
use App\Models\TaskEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudySessionTest extends TestCase
{
    use RefreshDatabase;

    // ── Researcher controls ──────────────────────────────────────

    public function test_researcher_can_set_participant_and_condition(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/study/session?p=P01&condition=static')
            ->assertRedirect(route('user.dashboard'))
            ->assertSessionHas('study.participant', 'P01')
            ->assertSessionHas('study.condition', 'static');
    }

    public function test_condition_reset_clears_the_session_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['study.participant' => 'P01', 'study.condition' => 'adaptive'])
            ->get('/study/session?condition=reset')
            ->assertSessionMissing('study.participant')
            ->assertSessionMissing('study.condition');
    }

    public function test_invalid_condition_returns_422(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/study/session?condition=banana')->assertStatus(422);
    }

    public function test_invalid_participant_code_returns_422(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/study/session?p=bad%20code!')->assertStatus(422);
    }

    public function test_guest_cannot_use_study_controls(): void
    {
        $this->get('/study/session?p=P01&condition=static')->assertRedirect('/login');
    }

    public function test_status_reports_current_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['study.participant' => 'P03', 'study.condition' => 'static'])
            ->getJson('/study/status')
            ->assertOk()
            ->assertJson(['participant' => 'P03', 'condition' => 'static', 'adaptive' => false]);
    }

    // ── The condition switches the adaptive layer per session ────

    public function test_static_condition_turns_adaptive_mode_off_for_the_session(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->withSession(['study.condition' => 'static'])
            ->get(route('user.appointments.book'))
            ->assertOk()
            ->assertSee('adaptiveEnabled: false', false);
    }

    public function test_adaptive_condition_overrides_a_global_off_setting(): void
    {
        config(['accessibility.adaptive_mode_enabled' => false]);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->withSession(['study.condition' => 'adaptive'])
            ->get(route('user.appointments.book'))
            ->assertOk()
            ->assertSee('adaptiveEnabled: true', false);
    }

    public function test_without_a_condition_the_global_setting_applies(): void
    {
        config(['accessibility.adaptive_mode_enabled' => false]);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('user.appointments.book'))
            ->assertOk()
            ->assertSee('adaptiveEnabled: false', false);
    }

    // ── Events carry participant and condition ───────────────────

    public function test_struggle_events_store_participant_and_condition(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['study.participant' => 'P02', 'study.condition' => 'adaptive'])
            ->postJson('/api/struggle-events', [
                'screen'        => 'appointments.book',
                'event_type'    => 'dead_taps',
                'trigger_value' => 3,
            ])->assertStatus(201);

        $this->assertDatabaseHas('struggle_events', [
            'user_id'          => $user->id,
            'participant_code' => 'P02',
            'study_condition'  => 'adaptive',
            'event_type'       => 'dead_taps',
        ]);
    }

    public function test_struggle_events_without_a_study_session_leave_the_fields_null(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/api/struggle-events', [
            'screen'        => 'appointments.book',
            'event_type'    => 'idle_timeout',
            'trigger_value' => 15000,
        ])->assertStatus(201);

        $event = StruggleEvent::latest('id')->first();
        $this->assertNull($event->participant_code);
        $this->assertNull($event->study_condition);
    }

    // ── Task events ──────────────────────────────────────────────

    public function test_task_events_store_start_and_completion_with_study_fields(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['study.participant' => 'P04', 'study.condition' => 'static'])
            ->postJson('/api/task-events', ['screen' => 'appointments.book', 'event' => 'started'])
            ->assertStatus(201);

        $this->actingAs($user)
            ->withSession(['study.participant' => 'P04', 'study.condition' => 'static'])
            ->postJson('/api/task-events', ['screen' => 'appointments.book', 'event' => 'completed'])
            ->assertStatus(201);

        $this->assertSame(2, TaskEvent::where('participant_code', 'P04')->count());
        $this->assertDatabaseHas('task_events', [
            'participant_code' => 'P04',
            'study_condition'  => 'static',
            'screen'           => 'appointments.book',
            'event'            => 'completed',
        ]);
    }

    public function test_task_event_with_invalid_event_returns_422(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/api/task-events', ['screen' => 'appointments.book', 'event' => 'exploded'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['event']);

        $this->assertDatabaseCount('task_events', 0);
    }

    public function test_task_event_without_screen_returns_422(): void
    {
        $this->postJson('/api/task-events', ['event' => 'started'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['screen']);
    }
}
