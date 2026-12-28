<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'title',
    'slug',
    'subtitle',
    'description',
    'theme_badge',
    'registration_start',
    'registration_end',
    'event_date',
    'quota',
    'fee_amount',
    'status',
    'is_featured',
])]
class OlympiadEvent extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'registration_start' => 'datetime',
            'registration_end' => 'datetime',
            'event_date' => 'datetime',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * @return BelongsToMany<Subject, $this>
     */
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'olympiad_event_subject');
    }

    /**
     * @return HasMany<OlympiadRound, $this>
     */
    public function rounds(): HasMany
    {
        return $this->hasMany(OlympiadRound::class)->orderBy('round_order');
    }

    /**
     * @return HasMany<OlympiadRegistration, $this>
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(OlympiadRegistration::class);
    }

    /**
     * @return HasMany<Certificate, $this>
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }
}
