<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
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

foreach ($timeline as $i => $item) {
    echo "Index $i: " . $item['type'] . " at " . $item['carbon']->toDateTimeString() . "\n";
}
