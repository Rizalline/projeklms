<?php

namespace App\Models;

use Database\Factories\EnrollmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletingScope;

#[Fillable(['user_id', 'course_id', 'enrolled_at'])]
class Enrollment extends Model
{
    /** @use HasFactory<EnrollmentFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['enrolled_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        $relation = $this->belongsTo(User::class);
        $relation->getQuery()->withoutGlobalScope(SoftDeletingScope::class);

        return $relation;
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(Progress::class);
    }

    public function isCompleted(): bool
    {
        $publishedLessons = $this->course->lessons->where('is_published', true);

        if ($publishedLessons->isEmpty()) {
            return false;
        }

        $completedLessonIds = $this->progress
            ->filter(fn (Progress $progress): bool => $progress->completed_at !== null)
            ->pluck('lesson_id');

        return $publishedLessons->every(
            fn (Lesson $lesson): bool => $completedLessonIds->contains($lesson->getKey()),
        );
    }
}
