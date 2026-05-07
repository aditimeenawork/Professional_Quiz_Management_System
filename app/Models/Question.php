<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Question extends Model
{
    public const TYPE_BINARY = 'binary';

    public const TYPE_SINGLE_CHOICE = 'single_choice';

    public const TYPE_MULTIPLE_CHOICE = 'multiple_choice';

    public const TYPE_NUMBER_INPUT = 'number_input';

    public const TYPE_TEXT_INPUT = 'text_input';

    public const TYPES = [
        self::TYPE_BINARY,
        self::TYPE_SINGLE_CHOICE,
        self::TYPE_MULTIPLE_CHOICE,
        self::TYPE_NUMBER_INPUT,
        self::TYPE_TEXT_INPUT,
    ];

    public const TYPE_LABELS = [
        self::TYPE_BINARY => 'Binary',
        self::TYPE_SINGLE_CHOICE => 'Single Choice',
        self::TYPE_MULTIPLE_CHOICE => 'Multiple Choice',
        self::TYPE_NUMBER_INPUT => 'Number Input',
        self::TYPE_TEXT_INPUT => 'Text Input',
    ];

    protected $fillable = [
        'quiz_id',
        'question_text',
        'question_type',
        'points',
        'options',
        'correct_answers',
        'media_type',
        'media_path',
        'video_url',
    ];

    protected $casts = [
        'options' => 'array',
        'correct_answers' => 'array',
        'points' => 'integer',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_LABELS[$this->question_type] ?? $this->question_type;
    }

    public function hasValidAnswerConfiguration(): bool
    {
        $answers = $this->correct_answers ?? [];

        if (empty($answers)) {
            return false;
        }

        if ($this->question_type === self::TYPE_BINARY) {
            return count($answers) === 1 && in_array($answers[0], ['Yes', 'No'], true);
        }

        if (in_array($this->question_type, [self::TYPE_SINGLE_CHOICE, self::TYPE_MULTIPLE_CHOICE], true)) {
            $options = $this->options ?? [];

            if (count($options) < 2) {
                return false;
            }

            foreach ($options as $option) {
                if (trim((string) ($option['text'] ?? '')) === '' && empty($option['image'])) {
                    return false;
                }
            }

            foreach ($answers as $answer) {
                if (! array_key_exists((int) $answer, $options)) {
                    return false;
                }
            }

            return true;
        }

        return trim((string) ($answers[0] ?? '')) !== '';
    }

    public function deleteStoredMedia(): void
    {
        if ($this->media_path && Storage::disk('public')->exists($this->media_path)) {
            Storage::disk('public')->delete($this->media_path);
        }

        foreach ($this->options ?? [] as $option) {
            if (! empty($option['image']) && Storage::disk('public')->exists($option['image'])) {
                Storage::disk('public')->delete($option['image']);
            }
        }
    }

    public function getVideoEmbedUrlAttribute()
    {
        if (! $this->video_url) {
            return null;
        }

        $host = parse_url($this->video_url, PHP_URL_HOST);
        $path = parse_url($this->video_url, PHP_URL_PATH);
        $query = parse_url($this->video_url, PHP_URL_QUERY);

        if (! $host) {
            return $this->video_url;
        }

        $host = strtolower(str_replace('www.', '', $host));

        if ($host === 'youtu.be') {
            return 'https://www.youtube.com/embed/'.ltrim((string) $path, '/');
        }

        if (in_array($host, ['youtube.com', 'm.youtube.com'], true)) {
            if (str_starts_with((string) $path, '/embed/')) {
                return $this->video_url;
            }

            parse_str((string) $query, $queryParams);

            if (! empty($queryParams['v'])) {
                return 'https://www.youtube.com/embed/'.$queryParams['v'];
            }
        }

        return $this->video_url;
    }
}
