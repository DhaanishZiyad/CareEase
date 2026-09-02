<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\HealthcareProvider;
use App\Models\ProviderAvailability;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentBookingTest extends TestCase
{
    use RefreshDatabase;

    // ── Helpers ──────────────────────────────────────────────────

    /** Create a user, a provider linked to them, and availability on a given day. */
    private function scaffoldAvailableBooking(int $dayOfWeek, string $time): array
    {
        $user = User::factory()->create(['role' => 'user']);

        $provider = HealthcareProvider::create([
            'user_id'   => $user->id,
            'name'      => 'Dr. Test',
            'specialty' => 'General Practice',
            'location'  => 'Test Clinic',
        ]);

        ProviderAvailability::create([
            'provider_id' => $provider->id,
            'day_of_week' => $dayOfWeek,
            'time'        => $time,
        ]);

        // Find the next date whose day-of-week matches
        $date = Carbon::now()->next($dayOfWeek);
        // Ensure we don't use today if it would be before now in the day
        if ($date->isToday()) {
            $date = $date->addWeek();
        }

        return compact('user', 'provider', 'date', 'time');
    }

    // ── GET /user/appointments/available-dates ────────────────────

    public function test_available_dates_endpoint_returns_upcoming_dates_for_provider(): void
    {
        ['user' => $user, 'provider' => $provider, 'date' => $date]
            = $this->scaffoldAvailableBooking(Carbon::MONDAY, '9:00 AM');

        $response = $this->actingAs($user)->getJson(
            route('user.appointments.available-dates') . '?provider_id=' . $provider->id
        );

        $response->assertOk()
                 ->assertJsonStructure(['dates']);
        
        $dates = $response->json('dates');
        $this->assertNotEmpty($dates);
        // Verify the first returned date falls on the correct day of week (Monday)
        $firstDate = Carbon::parse($dates[0]['date']);
        $this->assertEquals(Carbon::MONDAY, $firstDate->dayOfWeek);
        $this->assertEquals($firstDate->format('D, M j'), $dates[0]['label']);
    }

    // ── GET /user/appointments/available-times ────────────────────

    public function test_available_times_endpoint_returns_slots_for_valid_provider_and_date(): void
    {
        ['user' => $user, 'provider' => $provider, 'date' => $date, 'time' => $time]
            = $this->scaffoldAvailableBooking(Carbon::MONDAY, '9:00 AM');

        $response = $this->actingAs($user)->getJson(
            route('user.appointments.available-times')
                . '?provider_id=' . $provider->id
                . '&date=' . $date->toDateString()
        );

        $response->assertOk()
                 ->assertJsonStructure(['times'])
                 ->assertJsonFragment(['times' => ['9:00 AM']]);
    }

    public function test_available_times_endpoint_excludes_already_booked_slot(): void
    {
        ['user' => $user, 'provider' => $provider, 'date' => $date, 'time' => $time]
            = $this->scaffoldAvailableBooking(Carbon::MONDAY, '9:00 AM');

        // Book the only slot
        Appointment::create([
            'user_id'     => $user->id,
            'provider_id' => $provider->id,
            'date'        => $date->toDateString(),
            'time'        => '9:00 AM',
            'status'      => 'upcoming',
        ]);

        $response = $this->actingAs($user)->getJson(
            route('user.appointments.available-times')
                . '?provider_id=' . $provider->id
                . '&date=' . $date->toDateString()
        );

        $response->assertOk()
                 ->assertExactJson(['times' => []]);
    }

    // ── POST /user/appointments (store) ──────────────────────────

    public function test_valid_provider_date_time_books_successfully(): void
    {
        ['user' => $user, 'provider' => $provider, 'date' => $date, 'time' => $time]
            = $this->scaffoldAvailableBooking(Carbon::WEDNESDAY, '10:00 AM');

        $response = $this->actingAs($user)->postJson(
            route('user.appointments.store'),
            [
                'provider_id' => $provider->id,
                'date'        => $date->toDateString(),
                'time'        => '10:00 AM',
                'notes'       => 'Routine check.',
            ]
        );

        $response->assertOk()
                 ->assertJson(['success' => true]);

        // SQLite stores date as datetime; use the Appointment model to verify
        $this->assertSame(1, Appointment::where('user_id', $user->id)
            ->where('provider_id', $provider->id)
            ->whereDate('date', $date->toDateString())
            ->where('time', '10:00 AM')
            ->where('status', 'upcoming')
            ->count());
    }

    public function test_time_not_in_provider_availability_returns_422(): void
    {
        ['user' => $user, 'provider' => $provider, 'date' => $date]
            = $this->scaffoldAvailableBooking(Carbon::WEDNESDAY, '10:00 AM');

        // Submit a time that is NOT in the availability
        $response = $this->actingAs($user)->postJson(
            route('user.appointments.store'),
            [
                'provider_id' => $provider->id,
                'date'        => $date->toDateString(),
                'time'        => '3:00 PM', // not seeded
            ]
        );

        $response->assertStatus(422)
                 ->assertJson(['success' => false]);

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_booking_already_taken_slot_returns_422(): void
    {
        ['user' => $user, 'provider' => $provider, 'date' => $date, 'time' => $time]
            = $this->scaffoldAvailableBooking(Carbon::THURSDAY, '2:00 PM');

        // First booking fills the slot
        Appointment::create([
            'user_id'     => $user->id,
            'provider_id' => $provider->id,
            'date'        => $date->toDateString(),
            'time'        => '2:00 PM',
            'status'      => 'upcoming',
        ]);

        // Second attempt on the same slot
        $response = $this->actingAs($user)->postJson(
            route('user.appointments.store'),
            [
                'provider_id' => $provider->id,
                'date'        => $date->toDateString(),
                'time'        => '2:00 PM',
            ]
        );

        $response->assertStatus(422)
                 ->assertJson(['success' => false]);

        // Only 1 appointment should exist
        $this->assertDatabaseCount('appointments', 1);
    }

    public function test_booking_requires_authentication(): void
    {
        $response = $this->postJson(route('user.appointments.store'), [
            'provider_id' => 1,
            'date'        => now()->addDay()->toDateString(),
            'time'        => '9:00 AM',
        ]);

        // Unauthenticated → redirected or 401/403
        $response->assertStatus(401);
    }

    // ── POST /user/appointments/{appointment}/cancel ────────────────────

    public function test_user_can_cancel_their_own_appointment(): void
    {
        ['user' => $user, 'provider' => $provider, 'date' => $date, 'time' => $time] 
            = $this->scaffoldAvailableBooking(Carbon::MONDAY, '9:00 AM');

        $appointment = Appointment::create([
            'user_id' => $user->id,
            'provider_id' => $provider->id,
            'date' => $date->toDateString(),
            'time' => $time,
            'status' => 'upcoming',
        ]);

        $response = $this->actingAs($user)->postJson(route('user.appointments.cancel', $appointment));

        $response->assertOk();
        $this->assertEquals('cancelled', $appointment->fresh()->status);
    }

    public function test_user_cannot_cancel_another_users_appointment(): void
    {
        $otherUser = User::factory()->create(['role' => 'user']);
        ['user' => $user, 'provider' => $provider, 'date' => $date, 'time' => $time] 
            = $this->scaffoldAvailableBooking(Carbon::MONDAY, '9:00 AM');

        $appointment = Appointment::create([
            'user_id' => $otherUser->id,
            'provider_id' => $provider->id,
            'date' => $date->toDateString(),
            'time' => $time,
            'status' => 'upcoming',
        ]);

        $response = $this->actingAs($user)->postJson(route('user.appointments.cancel', $appointment));

        $response->assertForbidden();
        $this->assertEquals('upcoming', $appointment->fresh()->status);
    }
}
