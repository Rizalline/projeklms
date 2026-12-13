<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => fake()->sentence(3),
            'slug' => fake()->unique()->slug(),
            'content' => fake()->paragraph(),
            'video_path' => null,
            'position' => fake()->unique()->numberBetween(1, 1000),
            'is_published' => true,
        ];
    }
}
