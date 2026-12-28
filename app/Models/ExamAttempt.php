<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'exam_id',
    'user_id',
    'exam_token_id',
    'started_at',
    'duration_minutes',
    'submitted_at',
    'status',
    'total_soal',
    'jawaban_benar',
    'jawaban_salah',
    'jawaban_kosong',
    'total_score',
    'nomor_sertifikat',
    'violation_count',
])]
class ExamAttempt extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'submitted_at' => 'datetime',
            'total_score' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Exam, $this>
     */
    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<ExamToken, $this>
     */
    public function examToken(): BelongsTo
    {
        return $this->belongsTo(ExamToken::class);
    }

    /**
     * @return HasMany<ExamAnswer, $this>
     */
    public function answers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class);
    }

    /**
     * @return HasMany<ExamViolation, $this>
     */
    public function violations(): HasMany
    {
        return $this->hasMany(ExamViolation::class);
    }
}
