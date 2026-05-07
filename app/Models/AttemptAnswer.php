<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttemptAnswer extends Model
{
    protected $fillable = [
        'quiz_attempt_id',
        'question_id',
        'question_text',
        'question_type',
        'options_snapshot',
        'correct_answers_snapshot',
        'submitted_answer',
        'is_correct',
        'points_awarded',
        'points_possible',
    ];

    protected $casts = [
        'options_snapshot' => 'array',
        'correct_answers_snapshot' => 'array',
        'submitted_answer' => 'array',
        'is_correct' => 'boolean',
    ];

    public function attempt()
    {
        return $this->belongsTo(QuizAttempt::class, 'quiz_attempt_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
