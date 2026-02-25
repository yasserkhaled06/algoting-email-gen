<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'source',
        'status',
        'notes',
        'consent_email',
        'created_by',
    ];

    protected $casts = [
        'consent_email' => 'boolean',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Lead $lead) {
            $lead->unsubscribe_token = Str::random(64);
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function calls()
    {
        return $this->hasMany(Call::class)->orderByDesc('call_time');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class)->orderByDesc('scheduled_at');
    }

    public function emails()
    {
        return $this->hasMany(Email::class)->orderByDesc('created_at');
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class)->orderBy('scheduled_for');
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * RGPD: anonymise les données personnelles
     */
    public function anonymise(): void
    {
        $this->update([
            'first_name'    => 'Anonyme',
            'last_name'     => 'Anonyme',
            'email'         => "anonyme_{$this->id}@deleted.local",
            'phone'         => null,
            'notes'         => null,
            'consent_email' => false,
        ]);
    }
}
