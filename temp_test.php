<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
$appts = $user->appointments()->get();
foreach($appts as $appt) {
    $apptCarbon = \Carbon\Carbon::parse(\Carbon\Carbon::parse($appt->date)->format('Y-m-d') . ' ' . $appt->time);
    echo "Appt ID: {$appt->id} | Date: {$appt->date} | Time: {$appt->time} | Carbon: {$apptCarbon->toDateTimeString()} | isPast: " . ($apptCarbon->isPast() ? 'true' : 'false') . "\n";
}
echo "Now: " . now()->toDateTimeString() . "\n";
