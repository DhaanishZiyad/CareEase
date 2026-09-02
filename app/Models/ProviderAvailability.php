<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProviderAvailability extends Model
{
    protected $fillable = [
        'provider_id',
        'day_of_week',
        'time',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(HealthcareProvider::class, 'provider_id');
    }
}
