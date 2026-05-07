<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $table = 'quizzes';

    protected $fillable = [
        'quiz_title',
        'quiz_description',
        'no_of_qsts',
        'time_allotted',
        'status',
        'available_from',
        'available_until',
        'pass_percentage',
        'max_attempts',
        'randomize_questions',
        'randomize_options',
        'review_enabled',
    ];

    protected $casts = [
        'available_from' => 'datetime',
        'available_until' => 'datetime',
        'pass_percentage' => 'integer',
        'max_attempts' => 'integer',
        'randomize_questions' => 'boolean',
        'randomize_options' => 'boolean',
        'review_enabled' => 'boolean',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function scopePublished($query)
    {
        return $query->whereRaw('LOWER(TRIM(status)) = ?', ['published']);
    }

    public function scopeVisibleToStudents($query)
    {
        return $query->published()
            ->available()
            ->whereHas('questions');
    }

    public function scopeAvailable($query)
    {
        return $query
            ->where(function ($query) {
                $query->whereNull('available_from')
                    ->orWhere('available_from', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('available_until')
                    ->orWhere('available_until', '>=', now());
            });
    }

    public function isAvailable(): bool
    {
        return $this->status === 'published'
            && (! $this->available_from || $this->available_from->lte(now()))
            && (! $this->available_until || $this->available_until->gte(now()));
    }

    public function hasAttemptsRemainingFor(User $user): bool
    {
        if (! $this->max_attempts) {
            return true;
        }

        $submittedAttempts = $this->attempts()
            ->where('user_id', $user->id)
            ->where('status', QuizAttempt::STATUS_SUBMITTED)
            ->count();

        return $submittedAttempts < $this->max_attempts;
    }

    public function readinessErrors(): array
    {
        $errors = [];
        $questions = $this->questions;

        if ($questions->count() < $this->no_of_qsts) {
            $errors[] = "Add all required questions ({$questions->count()}/{$this->no_of_qsts} added).";
        }

        foreach ($questions as $question) {
            if (! $question->hasValidAnswerConfiguration()) {
                $errors[] = 'Fix the answer configuration for: '.str($question->question_text)->limit(60);
            }
        }

        return $errors;
    }
}
