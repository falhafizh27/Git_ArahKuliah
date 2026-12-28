<?php

namespace Tests\Feature;

use App\Models\AiConsultation;
use App\Models\Course;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedbackFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_save_feedback_and_load_it_with_consultation(): void
    {
        $role = Role::create(['name' => 'student']);
        $student = User::factory()->create(['role_id' => $role->id]);
        $course = Course::create([
            'code' => 'DB102',
            'name' => 'Basis Data Lanjut',
            'semester' => 3,
            'sks' => 3,
        ]);
        $consultation = AiConsultation::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'question' => 'Jelaskan normalisasi.',
            'ai_response' => 'Normalisasi mengurangi redundansi.',
        ]);

        $response = $this->actingAs($student)
            ->from(route('consultations.show', $consultation))
            ->post(route('consultations.feedback', $consultation), [
                'rating' => 5,
                'comment' => 'Jawaban ini membantu.',
            ]);

        $response->assertRedirect(route('consultations.show', $consultation));
        $this->assertDatabaseHas('consultation_feedbacks', [
            'consultation_id' => $consultation->id,
            'rating' => 5,
            'comment' => 'Jawaban ini membantu.',
        ]);

        $this->get(route('consultations.show', $consultation))
            ->assertOk()
            ->assertSee('Jawaban ini membantu.');
    }

    public function test_student_cannot_submit_feedback_for_another_users_consultation(): void
    {
        $role = Role::create(['name' => 'student']);
        $owner = User::factory()->create(['role_id' => $role->id]);
        $otherStudent = User::factory()->create(['role_id' => $role->id]);
        $course = Course::create([
            'code' => 'DB103',
            'name' => 'Sistem Basis Data',
            'semester' => 4,
            'sks' => 3,
        ]);
        $consultation = AiConsultation::create([
            'user_id' => $owner->id,
            'course_id' => $course->id,
            'question' => 'Pertanyaan privat.',
            'ai_response' => 'Jawaban privat.',
        ]);

        $this->actingAs($otherStudent)
            ->post(route('consultations.feedback', $consultation), ['rating' => 5])
            ->assertForbidden();

        $this->assertDatabaseCount('consultation_feedbacks', 0);
    }
}
