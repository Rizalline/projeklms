<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_send_feedback_from_landing_page(): void
    {
        $this->post(route('feedback.store'), [
            'name' => 'Nadia',
            'email' => 'nadia@example.com',
            'course' => 'Basic English',
            'message' => 'Materinya sangat membantu.',
        ])->assertRedirect(route('home'));

        $this->assertDatabaseHas('feedback', ['email' => 'nadia@example.com', 'course' => 'Basic English']);
    }
}
