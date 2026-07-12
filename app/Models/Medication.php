<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medication extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'dosage_amount',
        'dosage_type',
        'times',
        'days',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'times' => 'array',
            'days' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(MedicationLog::class);
    }
}
