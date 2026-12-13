<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplatePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_uses_the_counselor_template(): void
    {
        $response = $this->get('/');

        $response->assertOk()->assertSee('Berani Berbahasa Inggris dengan Percaya Diri');
    }

    public function test_about_page_shows_distinct_student_testimonials(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Dina Pratama')
            ->assertSee('Latihan percakapan membuat saya lebih percaya diri berbicara dengan klien asing.')
            ->assertSee('Raka Wijaya')
            ->assertSee('Penjelasan grammar yang ringkas membantu saya menulis kalimat dengan lebih rapi.')
            ->assertSee('Salsa Maharani')
            ->assertSee('Try out dan pembahasan soal membuat persiapan TOEFL saya menjadi lebih terukur.')
            ->assertSee('Fajar Nugroho')
            ->assertSee('Saya belajar memilih kata yang tepat untuk email dan presentasi di tempat kerja.')
            ->assertSee('Nadia Putri')
            ->assertSee('Koreksi writing dari tutor membantu saya memahami kesalahan dan meningkatkan skor latihan.');
    }

    public function test_counselor_packages_match_published_courses_on_the_pricing_page(): void
    {
        $course = Course::factory()
            ->for(Category::factory(['name' => 'English']))
            ->create([
                'title' => 'English for Work',
                'description' => 'Practical workplace English.',
                'level' => 'B1',
                'price' => 275000,
            ]);
        $unpublishedCourse = Course::factory()
            ->for(Category::factory())
            ->create([
                'title' => 'Unpublished Course',
                'is_published' => false,
            ]);

        $this->get(route('counselor'))
            ->assertOk()
            ->assertSee($course->title)
            ->assertSee('275.000')
            ->assertSee('English')
            ->assertSee('Level B1')
            ->assertSee($course->description)
            ->assertSee(route('register.course', $course), false)
            ->assertSee('Beli Kursus')
            ->assertDontSee($unpublishedCourse->title)
            ->assertDontSee('99.000');
    }

    public function test_admin_dashboard_uses_the_drezoc_template(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Total Siswa');
    }

    public function test_landing_template_assets_are_publicly_available(): void
    {
        $this->assertFileExists(public_path('assets/landing/counselor/css/style.css'));
    }

    public function test_admin_template_assets_are_publicly_available(): void
    {
        $this->assertFileExists(public_path('assets/admin/drezoc/assets/css/theme.min.css'));
    }
}
