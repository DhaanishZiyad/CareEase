<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
if ($user) {
    // Delete all medication logs for today at 08:00
    $deletedCount = App\Models\MedicationLog::where('user_id', $user->id)
        ->whereDate('scheduled_date', today())
        ->where('scheduled_time', '08:00')
        ->delete();
        
    echo "Reset successful! Deleted " . $deletedCount . " taken records for 08:00.\n";
} else {
    echo "User not found.\n";
}
