<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'certificate_code',
    'user_id',
    'recipient_name',
    'school_name',
    'olympiad_event_id',
    'event_title',
    'subject_name',
    'achievement',
    'issued_at',
    'is_valid',
])]
class Certificate extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
            'is_valid' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<OlympiadEvent, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(OlympiadEvent::class, 'olympiad_event_id');
    }
}
