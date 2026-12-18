<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskEvent extends Model
{
    protected $fillable = [
        'user_id',
        'participant_code',
        'study_condition',
        'screen',
        'event',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
