<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'user_id',
        'provider_id',
        'date',
        'time',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(HealthcareProvider::class, 'provider_id');
    }

    public function getRelativeDateAttribute(): string
    {
        if (!$this->date) {
            return '';
        }

        $now = now()->startOfDay();
        $apptDate = $this->date->startOfDay();
        
        $diff = (int) $now->diffInDays($apptDate, false);

        if ($diff === 0) {
            return 'Today';
        } elseif ($diff === 1) {
            return 'Tomorrow';
        } elseif ($diff === -1) {
            return 'Yesterday';
        } elseif ($diff > 1 && $diff < 7) {
            return 'In ' . $diff . ' days';
        } elseif ($diff < -1 && $diff > -7) {
            return abs($diff) . ' days ago';
        }
        
        return $this->date->format('M j, Y');
    }
}
