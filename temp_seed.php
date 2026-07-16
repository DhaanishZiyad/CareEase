<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
if ($user) {
    $medsToSeed = [
        ['name' => 'Calcium', 'time' => '08:00', 'type' => 'Tablet', 'dosage' => '500mg'],
        ['name' => 'Vitamin D3', 'time' => '08:00', 'type' => 'Capsule', 'dosage' => '1000IU'],
        ['name' => 'Magnesium', 'time' => '08:00', 'type' => 'Tablet', 'dosage' => '250mg'],
    ];

    foreach ($medsToSeed as $medInfo) {
        $user->medications()->create([
            'name' => $medInfo['name'], 
            'dosage_amount' => $medInfo['dosage'], 
            'dosage_type' => $medInfo['type'], 
            'frequency' => 'daily', 
            'days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'times' => [$medInfo['time']], 
            'status' => 'active', 
            'instructions' => 'Take with water'
        ]);
        echo "Seeded " . $medInfo['name'] . " at " . $medInfo['time'] . ".\n";
    }
    
    echo "All extra medications seeded successfully.\n";
} else {
    echo "User not found.\n";
}
