<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
if ($user) {
    // Delete all medication logs for today to reset the statuses
    $deleted = App\Models\MedicationLog::where('user_id', $user->id)
        ->whereDate('scheduled_date', today())
        ->delete();
        
    echo "Successfully deleted $deleted medication logs for today. Your timeline is now completely reset!\n";
} else {
    echo "User not found.\n";
}
