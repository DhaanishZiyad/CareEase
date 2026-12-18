<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\HealthcareProvider;
use App\Models\Medication;
use App\Models\MedicationLog;
use App\Models\StruggleEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class StudyJoinTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['accessibility.study_access_key' => 'secret', 'accessibility.study_admin_key' => 'admin-secret']);
    }

    private function demoUser(): User
    {
        return User::factory()->create(['email' => 'user@careease.com', 'role' => 'user']);
    }

    // ── Join link ────────────────────────────────────────────────

    public function test_join_page_shows_consent_and_does_not_sign_anyone_in(): void
    {
        $this->demoUser();

        $this->get('/join/P03-adaptive?key=secret')
            ->assertOk()
            ->assertSee('Session P03')
            ->assertSee('I understand, start');

        $this->assertGuest();
    }

    public function test_starting_signs_in_demo_user_and_sets_participant_and_condition(): void
    {
        $this->demoUser();

        $this->post('/join/P03-Static', ['key' => 'secret'])
            ->assertRedirect(route('user.dashboard'))
            ->assertSessionHas('study.participant', 'P03')
            ->assertSessionHas('study.condition', 'static');

        $this->assertAuthenticated();
    }

    public function test_participant_codes_may_contain_hyphens(): void
    {
        $this->demoUser();

        $this->post('/join/P-03-adaptive', ['key' => 'secret'])
            ->assertSessionHas('study.participant', 'P-03')
            ->assertSessionHas('study.condition', 'adaptive');
    }

    public function test_bad_codes_and_keys_are_not_found(): void
    {
        $this->demoUser();

        $this->get('/join/P03-banana?key=secret')->assertNotFound();
        $this->get('/join/P03-adaptive')->assertNotFound();
        $this->get('/join/P03-adaptive?key=wrong')->assertNotFound();
        $this->post('/join/P03-adaptive', ['key' => 'wrong'])->assertNotFound();
        $this->assertGuest();
    }

    public function test_join_can_be_switched_off(): void
    {
        $this->demoUser();
        config(['accessibility.study_join_enabled' => false]);

        $this->get('/join/P03-adaptive?key=secret')->assertNotFound();
    }

    public function test_starting_a_session_resets_the_demo_account_but_keeps_research_data(): void
    {
        Carbon::setTestNow('2026-12-21 14:07:00');

        $user = $this->demoUser();

        $med = Medication::create([
            'user_id' => $user->id, 'name' => 'Lisinopril 10mg', 'dosage_amount' => '1',
            'dosage_type' => 'Tablet', 'times' => ['08:00 AM'], 'days' => ['Mon'], 'status' => 'active',
        ]);
        Medication::create([
            'user_id' => $user->id, 'name' => 'Added by a participant', 'dosage_amount' => '1',
            'dosage_type' => 'Tablet', 'times' => ['09:00 AM'], 'days' => ['Mon'], 'status' => 'active',
        ]);
        MedicationLog::create([
            'medication_id' => $med->id, 'user_id' => $user->id, 'taken_at' => now(),
            'scheduled_time' => '08:00 AM', 'scheduled_date' => today(),
        ]);

        $providers = [];
        foreach (['Dr. Silva', 'Dr. Perera', 'Dr. Fernando', 'Dr. Wickrama'] as $name) {
            $providers[$name] = HealthcareProvider::create([
                'user_id' => $user->id, 'name' => $name, 'specialty' => 'General', 'location' => 'Clinic',
            ]);
        }
        Appointment::create([
            'user_id' => $user->id, 'provider_id' => $providers['Dr. Silva']->id,
            'date' => today()->toDateString(), 'time' => '10:00 AM', 'status' => 'upcoming', 'notes' => 'Booked by last participant',
        ]);

        StruggleEvent::create([
            'user_id' => $user->id, 'screen' => 'appointments.book', 'event_type' => 'idle_timeout',
            'trigger_value' => 15000, 'participant_code' => 'P02', 'study_condition' => 'adaptive',
        ]);

        $this->post('/join/P03-adaptive', ['key' => 'secret'])->assertRedirect();

        $this->assertSame(0, MedicationLog::count());
        $this->assertSame(['02:05 PM'], $med->fresh()->times);                // due right now
        $this->assertSame(1, Medication::count());                           // participant's own medication removed
        $this->assertSame(6, Appointment::count());                          // standard set restored
        $this->assertSame(0, Appointment::where('notes', 'Booked by last participant')->count());
        $this->assertSame(1, StruggleEvent::count());                        // research data untouched

        Carbon::setTestNow();
    }

    // ── Export download ──────────────────────────────────────────

    public function test_export_page_needs_the_admin_key(): void
    {
        $this->get('/study/export')->assertNotFound();
        $this->get('/study/export?key=wrong')->assertNotFound();
        $this->get('/study/export?key=admin-secret')->assertOk()->assertSee('task_summary.csv');
    }

    public function test_export_is_off_when_no_admin_key_is_configured(): void
    {
        config(['accessibility.study_admin_key' => null]);

        $this->get('/study/export?key=')->assertNotFound();
    }

    public function test_csv_download_returns_the_file(): void
    {
        StruggleEvent::create([
            'screen' => 'appointments.book', 'event_type' => 'dead_taps', 'trigger_value' => 3,
            'participant_code' => 'P01', 'study_condition' => 'adaptive',
        ]);

        $response = $this->get('/study/export/struggle_events?key=admin-secret');

        $response->assertOk();
        $this->assertStringStartsWith('text/csv', $response->headers->get('content-type'));

        $csv = file_get_contents($response->baseResponse->getFile()->getPathname());
        $this->assertStringContainsString('participant_code', $csv);
        $this->assertStringContainsString('dead_taps', $csv);

        $this->get('/study/export/not_a_file?key=admin-secret')->assertNotFound();
        $this->get('/study/export/task_summary?key=wrong')->assertNotFound();
    }
}
