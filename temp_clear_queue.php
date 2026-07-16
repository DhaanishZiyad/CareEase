<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
if ($user) {
    // Mark all active meds for 08:00 and 10:00 as taken
    $medications = $user->medications()->where('status', 'active')->get();
    $todayName = now()->format('l');

    $count = 0;
    foreach ($medications as $med) {
        if (in_array($todayName, $med->days)) {
            foreach (['08:00', '10:00'] as $timeSlot) {
                if (in_array($timeSlot, $med->times)) {
                    // Create log if not exists
                    $exists = App\Models\MedicationLog::where('medication_id', $med->id)
                        ->whereDate('scheduled_date', today())
                        ->where('scheduled_time', $timeSlot)
                        ->exists();
                        
                    if (!$exists) {
                        App\Models\MedicationLog::create([
                            'user_id' => $user->id,
                            'medication_id' => $med->id,
                            'scheduled_date' => today()->format('Y-m-d'),
                            'scheduled_time' => $timeSlot,
                            'taken_at' => now(),
                        ]);
                        $count++;
                    }
                }
            }
        }
    }
    
    echo "Marked $count medications as taken to clear the queue.\n";
}
