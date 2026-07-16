<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
Auth::login($user);

// Execute the closure from web.php manually
$timeline = collect();

$medications = $user->medications()->where('status', 'active')->get();
$todayName = now()->format('l');

$todayMeds = [];
foreach ($medications as $med) {
    if (in_array($todayName, $med->days)) {
        foreach ($med->times as $time) {
            $todayMeds[] = ['medication' => $med, 'time' => $time];
        }
    }
}

$takenLogs = App\Models\MedicationLog::where('user_id', $user->id)
    ->whereDate('scheduled_date', today())
    ->get();

$takenToday = $takenLogs->map(function ($log) {
    return $log->medication_id . ':' . $log->scheduled_time;
})->toArray();

$firstTime = null;
$firstTimeMeds = [];
$groupedMeds = collect($todayMeds)->groupBy('time')->sortKeys();

foreach ($groupedMeds as $time => $medsAtTime) {
    $allTaken = true;
    foreach ($medsAtTime as $med) {
        if (!in_array($med['medication']->id . ':' . $time, $takenToday)) {
            $allTaken = false;
            break;
        }
    }

    if (!$allTaken) {
        $slotCarbon = \Carbon\Carbon::parse(today()->format('Y-m-d') . ' ' . $time);
        $timeline->push([
            'type' => 'timeSlot',
            'time' => $time,
            'meds' => $medsAtTime,
            'carbon' => $slotCarbon,
            'sort_time' => $slotCarbon->timestamp,
            'isTomorrow' => false
        ]);
    }
}

if ($groupedMeds->isNotEmpty() && $timeline->isEmpty()) {
    $firstTime = $groupedMeds->keys()->first();
    $tomorrowMedsAtTime = collect($todayMeds)->filter(function($m) use ($firstTime) {
        return $m['time'] === $firstTime;
    });

    $tomorrowDate = today()->addDay();
    $slotCarbon = \Carbon\Carbon::parse($tomorrowDate->format('Y-m-d') . ' ' . $firstTime);
    
    $timeline->push([
        'type' => 'timeSlot',
        'time' => $firstTime,
        'meds' => $tomorrowMedsAtTime,
        'carbon' => $slotCarbon,
        'sort_time' => $slotCarbon->timestamp,
        'isTomorrow' => true
    ]);
}

$allAppointments = $user->appointments()
    ->where('status', '!=', 'cancelled')
    ->with('provider')
    ->get();
    
foreach ($allAppointments as $appt) {
    $apptCarbon = \Carbon\Carbon::parse(\Carbon\Carbon::parse($appt->date)->format('Y-m-d') . ' ' . $appt->time);
    if (!$apptCarbon->isPast()) {
        $timeline->push([
            'type' => 'appointment',
            'appointment' => $appt,
            'carbon' => $apptCarbon,
            'sort_time' => $apptCarbon->timestamp,
        ]);
    }
}

$timeline = $timeline->sortBy('sort_time')->values();
$nextActivity = $timeline->first();
$subsequentEvents = $timeline->slice(1, 2);

echo "Next Activity Type: " . ($nextActivity ? $nextActivity['type'] : 'None') . "\n";
if ($nextActivity) echo "Time: " . $nextActivity['carbon']->toDateTimeString() . "\n";

echo "Subsequent Events: " . count($subsequentEvents) . "\n";
foreach($subsequentEvents as $se) {
    echo "  - " . $se['type'] . " at " . $se['carbon']->toDateTimeString() . "\n";
}
