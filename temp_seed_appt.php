<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
if ($user) {
    // Check if provider exists, or get first
    $provider = $user->healthcareProviders()->first();
    
    if (!$provider) {
        $provider = $user->healthcareProviders()->create([
            'name' => 'Dr. Silva',
            'specialty' => 'Cardiology',
            'location' => 'City Hospital, Block A'
        ]);
    }

    $appointment = $user->appointments()->create([
        'provider_id' => $provider->id,
        'date' => today()->format('Y-m-d'),
        'time' => '14:00', // 2:00 PM
        'status' => 'upcoming',
        'notes' => 'Follow-up for blood test results and general check-up'
    ]);
    
    echo "Seeded appointment for " . $appointment->date->format('Y-m-d') . " at " . $appointment->time . " with " . $provider->name . ".\n";
} else {
    echo "User not found.\n";
}
