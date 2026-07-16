<?php

return [
    'medication' => [
        // Number of minutes before scheduled time when a user can mark as taken without a warning prompt.
        'early_window' => 30,
        
        // Number of minutes after scheduled time before the medication is considered "Overdue".
        'grace_period' => 30,
    ],
];
