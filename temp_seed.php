<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
if ($user) {
    $user->medications()->create([
        'name' => 'Omega 3 Fish Oil', 
        'dosage_amount' => '1', 
        'dosage_type' => 'Capsule', 
        'frequency' => 'daily', 
        'days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        'times' => ['08:00'], 
        'status' => 'active', 
        'instructions' => 'With food'
    ]);
    echo "Medication seeded successfully.\n";
} else {
    echo "User not found.\n";
}
