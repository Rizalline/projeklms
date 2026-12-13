<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $everydayEnglish = Category::factory()->create([
            'name' => 'Everyday English',
            'slug' => 'everyday-english',
            'description' => 'Practical English for daily conversations.',
        ]);

        $workEnglish = Category::factory()->create([
            'name' => 'English for Work',
            'slug' => 'english-for-work',
            'description' => 'Professional English for the workplace.',
        ]);

        $everydayCourse = Course::factory()->for($everydayEnglish)->create([
            'title' => 'Everyday English Foundations',
            'slug' => 'everyday-english-foundations',
            'description' => 'Build confidence for essential daily English conversations.',
            'level' => 'A1',
        ]);

        $workCourse = Course::factory()->for($workEnglish)->create([
            'title' => 'English for Workplace Communication',
            'slug' => 'english-for-workplace-communication',
            'description' => 'Use clear English in emails, meetings, and presentations.',
            'level' => 'B1',
        ]);

        foreach ([$everydayCourse, $workCourse] as $course) {
            Lesson::factory()->for($course)->createMany([
                ['title' => 'Welcome and course goals', 'slug' => 'welcome-and-course-goals', 'position' => 1],
                ['title' => 'Key vocabulary', 'slug' => 'key-vocabulary', 'position' => 2],
                ['title' => 'Practice and review', 'slug' => 'practice-and-review', 'position' => 3],
            ]);
        }
    }
}
