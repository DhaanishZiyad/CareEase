<?php

namespace App\Support;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Puts the demo account back to a clean starting state for the next participant.
 *
 *  - removes every medication log and appointment (what the last participant did)
 *  - re-times the demo medications so one group of three is due right now, which
 *    makes the "take your medication" task available whatever time of day the
 *    session runs, with the remaining doses later in the day
 *  - removes medications that a participant added
 *  - restores the standard set of appointments
 *
 * Research data (struggle_events, task_events) is never touched.
 */
class StudyReset
{
    public static function run(User $user): void
    {
        DB::transaction(function () use ($user) {
            $user->medicationLogs()->delete();
            $user->appointments()->delete();

            self::rescheduleMedications($user);
            self::restoreAppointments($user);
        });
    }

    private static function rescheduleMedications(User $user): void
    {
        $now = now();

        // "Due now": the current time rounded down to 5 minutes (clamped so the later doses still fit before midnight).
        $dueNow = $now->copy()->setTime($now->hour, intdiv($now->minute, 5) * 5);
        $latestStart = $now->copy()->setTime(21, 30);
        if ($dueNow->gt($latestStart)) {
            $dueNow = $latestStart;
        }

        $lastDose = $now->copy()->setTime(23, 30);
        $later1 = self::cap($dueNow->copy()->addHours(2), $lastDose);
        $later2 = self::cap($dueNow->copy()->addHours(4), $lastDose);

        $fmt = fn (Carbon $t) => $t->format('h:i A');

        $schedule = [
            'Lisinopril 10mg'   => [$fmt($dueNow)],
            'Aspirin 81mg'      => [$fmt($dueNow)],
            'Vitamin D'         => [$fmt($dueNow)],
            'Ibuprofen 400mg'   => [$fmt($later1)],
            'Paracetamol 500mg' => [$fmt($later1), $fmt($later2)],
            'Metformin 500mg'   => [$fmt($later2)],
            'Atorvastatin 20mg' => [$fmt($later2)],
            'Melatonin 5mg'     => [$fmt($later2)],
        ];

        foreach ($user->medications()->get() as $medication) {
            if (! isset($schedule[$medication->name])) {
                $medication->delete(); // added by a participant
                continue;
            }

            $medication->update([
                'times'  => array_values(array_unique($schedule[$medication->name])),
                'status' => 'active',
            ]);
        }
    }

    private static function restoreAppointments(User $user): void
    {
        $providers = $user->healthcareProviders()->get()->keyBy('name');
        $now = now();

        // Today's appointment: about three hours from now, on the half hour.
        $minutes = (int) (ceil(($now->copy()->addHours(3)->hour * 60 + $now->copy()->addHours(3)->minute) / 30) * 30);
        $today = $now->copy()->startOfDay()->addMinutes($minutes);

        $appointments = [
            ['Dr. Silva',    $today->toDateString(),                   $today->format('h:i A'), 'upcoming',  'Routine general checkup. Bring previous blood test results.'],
            ['Dr. Perera',   $now->copy()->addDays(1)->toDateString(),  '09:00 AM',             'upcoming',  'Regular dental cleaning.'],
            ['Dr. Wickrama', $now->copy()->addDays(2)->toDateString(),  '11:30 AM',             'upcoming',  'Eye exam for new glasses.'],
            ['Dr. Fernando', $now->copy()->addDays(14)->toDateString(), '02:00 PM',             'upcoming',  'Follow up on heart medication.'],
            ['Dr. Silva',    $now->copy()->subDays(20)->toDateString(), '11:00 AM',             'completed', 'Annual health review completed.'],
            ['Dr. Fernando', $now->copy()->subDays(45)->toDateString(), '03:00 PM',             'completed', 'Heart function check — all clear.'],
        ];

        foreach ($appointments as [$providerName, $date, $time, $status, $notes]) {
            $provider = $providers->get($providerName);
            if (! $provider) {
                continue;
            }

            Appointment::create([
                'user_id'     => $user->id,
                'provider_id' => $provider->id,
                'date'        => $date,
                'time'        => $time,
                'status'      => $status,
                'notes'       => $notes,
            ]);
        }
    }

    private static function cap(Carbon $time, Carbon $limit): Carbon
    {
        return $time->gt($limit) ? $limit->copy() : $time;
    }
}
