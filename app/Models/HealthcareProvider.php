<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HealthcareProvider extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'specialty',
        'location',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'provider_id');
    }

    public function availabilities(): HasMany
    {
        return $this->hasMany(ProviderAvailability::class, 'provider_id');
    }

    /**
     * Return the time strings available for this provider on a given date,
     * excluding any slot already booked by a non-cancelled appointment.
     *
     * @param  \Carbon\Carbon  $date
     * @return \Illuminate\Support\Collection<int, string>
     */
    public function availableTimesFor(Carbon $date): \Illuminate\Support\Collection
    {
        // Normalise a time string to "H:i A" via Carbon so that "02:00 PM" and
        // "2:00 PM" are treated as identical when filtering.
        $normalise = fn (string $t): string =>
            Carbon::createFromFormat('g:i A', trim($t))->format('g:i A');

        // Times booked on this exact date (not cancelled), normalised
        $booked = $this->appointments()
            ->whereDate('date', $date->toDateString())
            ->where('status', '!=', 'cancelled')
            ->pluck('time')
            ->map($normalise)
            ->all();

        return $this->availabilities()
            ->where('day_of_week', $date->dayOfWeek)
            ->orderByRaw("CAST(SUBSTR(time, 1, INSTR(time, ':') - 1) AS INTEGER)")
            ->orderBy('time')
            ->pluck('time')
            ->map($normalise)
            ->filter(fn ($t) => ! in_array($t, $booked))
            ->values();
    }

    /**
     * Return the next N upcoming dates (up to a lookahead window) that fall on
     * one of this provider's available days of the week.
     *
     * @param int $count Number of dates to return
     * @param int $lookaheadDays Maximum days to look ahead
     * @return array
     */
    public function nextAvailableDates(int $count = 6, int $lookaheadDays = 30): array
    {
        $availableDaysOfWeek = $this->availabilities()
            ->select('day_of_week')
            ->distinct()
            ->pluck('day_of_week')
            ->toArray();

        if (empty($availableDaysOfWeek)) {
            return [];
        }

        $dates = [];
        $currentDate = Carbon::today();
        $endDate = Carbon::today()->addDays($lookaheadDays);

        while ($currentDate->lte($endDate) && count($dates) < $count) {
            if (in_array($currentDate->dayOfWeek, $availableDaysOfWeek)) {
                $dates[] = [
                    'date' => $currentDate->toDateString(),
                    'label' => $currentDate->format('D, M j'),
                ];
            }
            $currentDate->addDay();
        }

        return $dates;
    }
}
