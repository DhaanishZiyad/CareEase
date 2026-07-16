<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
if ($user) {
    $medsData = [
        [
            'name' => 'Atorvastatin',
            'dosage_amount' => '20mg',
            'dosage_type' => 'Pill',
            'frequency' => 'daily',
            'color' => '#f87171',
            'instructions' => 'Take after dinner',
            'days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'times' => ['20:00'],
            'status' => 'active'
        ],
        [
            'name' => 'Melatonin',
            'dosage_amount' => '5mg',
            'dosage_type' => 'Pill',
            'frequency' => 'daily',
            'color' => '#818cf8',
            'instructions' => 'Take 30 mins before bed',
            'days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'times' => ['20:00'],
            'status' => 'active'
        ]
    ];

    foreach ($medsData as $data) {
        $user->medications()->create($data);
    }
    
    echo "Successfully added 2 medications for 8:00 PM (20:00).\n";
} else {
    echo "User not found.\n";
}
