<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_SUBMITTED = 'submitted';

    public const STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'quiz_id',
        'user_id',
        'user_identifier',
        'user_name',
        'user_email',
        'status',
        'score',
        'total_questions',
        'total_points',
        'started_at',
        'submitted_at',
        'expires_at',
        'question_order',
        'option_orders',
    ];

    protected $casts = [
        'score' => 'integer',
        'total_questions' => 'integer',
        'total_points' => 'integer',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'expires_at' => 'datetime',
        'question_order' => 'array',
        'option_orders' => 'array',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answers()
    {
        return $this->hasMany(AttemptAnswer::class);
    }

    public function getPercentageAttribute(): float
    {
        if ($this->total_points <= 0) {
            return 0;
        }

        return round(($this->score / $this->total_points) * 100, 2);
    }

    public function getPassedAttribute(): bool
    {
        return $this->percentage >= (int) ($this->quiz?->pass_percentage ?? 0);
    }

    public function getTimeTakenSecondsAttribute(): int
    {
        if (! $this->started_at || ! $this->submitted_at) {
            return 0;
        }

        return $this->started_at->diffInSeconds($this->submitted_at);
    }
}
