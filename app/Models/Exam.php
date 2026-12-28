<?php

namespace App\Models;

use App\Enums\ExamStatus;
use App\Enums\ExamType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'title',
    'type',
    'subject_id',
    'classroom_id',
    'olympiad_round_id',
    'created_by',
    'duration_minutes',
    'starts_at',
    'ends_at',
    'token',
    'token_expires_at',
    'shuffle_questions',
    'shuffle_options',
    'max_violations',
    'score_correct',
    'score_wrong',
    'score_empty',
    'passing_score',
    'show_result_immediately',
    'status',
    'model_ujian',
    'tipe_acak',
    'jumlah_soal_acak',
    'tingkat_kesulitan_acak',
])]
class Exam extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ExamType::class,
            'status' => ExamStatus::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'token_expires_at' => 'datetime',
            'shuffle_questions' => 'boolean',
            'shuffle_options' => 'boolean',
            'show_result_immediately' => 'boolean',
            'score_correct' => 'decimal:2',
            'score_wrong' => 'decimal:2',
            'score_empty' => 'decimal:2',
            'passing_score' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Subject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * @return BelongsTo<Classroom, $this>
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * @return BelongsTo<OlympiadRound, $this>
     */
    public function olympiadRound(): BelongsTo
    {
        return $this->belongsTo(OlympiadRound::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return BelongsToMany<Question, $this>
     */
    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'exam_questions')
            ->withPivot(['order', 'score_weight'])
            ->orderByPivot('order');
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function proctors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'exam_proctor');
    }

    /**
     * @return HasMany<ExamAttempt, $this>
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class);
    }

    /**
     * @return HasMany<ExamToken, $this>
     */
    public function tokens(): HasMany
    {
        return $this->hasMany(ExamToken::class);
    }
}
