<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ── Role Helpers ─────────────────────────────────────────

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function isSupport(): bool
    {
        return $this->role === 'support';
    }

    // ── Relationships ────────────────────────────────────────

    /**
     * For a User: the Support Persons who manage this user.
     */
    public function supportPersons(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'support_user', 'user_id', 'support_person_id')
                    ->withTimestamps();
    }

    /**
     * For a Support Person: the Users they manage.
     */
    public function managedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'support_user', 'support_person_id', 'user_id')
                    ->withTimestamps();
    }

    /**
     * Medications belonging to this user (patient).
     */
    public function medications(): HasMany
    {
        return $this->hasMany(Medication::class);
    }

    /**
     * Medication log entries for this user.
     */
    public function medicationLogs(): HasMany
    {
        return $this->hasMany(MedicationLog::class);
    }

    /**
     * Healthcare providers configured for this user.
     */
    public function healthcareProviders(): HasMany
    {
        return $this->hasMany(HealthcareProvider::class);
    }

    /**
     * Appointments for this user.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Medical records for this user.
     */
    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }
}
