<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicationLog extends Model
{
    protected $fillable = [
        'medication_id',
        'user_id',
        'taken_at',
        'scheduled_time',
        'scheduled_date',
    ];

    protected function casts(): array
    {
        return [
            'taken_at' => 'datetime',
            'scheduled_date' => 'date',
        ];
    }

    public function medication(): BelongsTo
    {
        return $this->belongsTo(Medication::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
