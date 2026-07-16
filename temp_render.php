<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
Auth::login($user);

// Create fake data
$appt = \App\Models\Appointment::with('provider')->find(5); // The 14:00 one we just made
$apptCarbon = \Carbon\Carbon::parse(\Carbon\Carbon::parse($appt->date)->format('Y-m-d') . ' ' . $appt->time);

$nextActivity = [
    'type' => 'appointment',
    'appointment' => $appt,
    'carbon' => $apptCarbon
];
$subsequentEvents = collect([]);

try {
    $view = view('user.dashboard', compact('nextActivity', 'subsequentEvents'))->render();
    file_put_contents('temp_view.html', $view);
    echo "SUCCESS\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
