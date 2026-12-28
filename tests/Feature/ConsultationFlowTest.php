<?php

namespace Tests\Feature;

use App\Models\AiConsultation;
use App\Models\Course;
use App\Models\Material;
use App\Models\Role;
use App\Models\User;
use App\Services\GroqStreamingClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Mockery\MockInterface;
use Tests\TestCase;

class ConsultationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_streamed_groq_answer_is_shown_and_saved_after_completion(): void
    {
        $streamBody = collect([
            ['choices' => [['delta' => ['content' => 'Normalisasi mengurangi ']]]],
            ['choices' => [['delta' => ['content' => 'redundansi data.']]]],
            ['choices' => [['delta' => ['content' => "\n\nRekomendasi: pelajari dependensi fungsional."]]]],
        ])->map(fn (array $chunk): string => 'data: '.json_encode($chunk))->implode("\n\n")."\n\ndata: [DONE]\n\n";
        $this->mock(GroqStreamingClient::class, function (MockInterface $mock) use ($streamBody): void {
            $mock->shouldReceive('streamCompletion')
                ->once()
                ->andReturnUsing(function (array $payload, string $apiKey, callable $onChunk) use ($streamBody): int {
                    $this->assertSame('test-groq-secret', $apiKey);
                    $this->assertSame('openai/gpt-oss-120b', $payload['model']);
                    $this->assertTrue($payload['stream']);
                    $this->assertNull($payload['stop']);
                    $this->assertSame(3072, $payload['max_completion_tokens']);
                    $this->assertStringContainsString('jangan melebihi 400 kata', mb_strtolower($payload['messages'][0]['content']));
                    $this->assertStringContainsString('Pastikan jawaban memiliki penutup yang utuh', $payload['messages'][0]['content']);
                    $this->assertStringContainsString('Pertanyaan tetap relevan jika membahas mata kuliah', $payload['messages'][0]['content']);
                    $this->assertStringContainsString('Jangan menyebut pertanyaan dasar atau luas sebagai di luar konteks', $payload['messages'][0]['content']);
                    $this->assertStringContainsString('Normalisasi basis data', $payload['messages'][1]['content']);

                    foreach (str_split($streamBody, 37) as $chunk) {
                        $onChunk($chunk);
                    }

                    return 200;
                });
        });
        config(['services.groq.api_key' => 'test-groq-secret']);

        [$student, $course] = $this->createStudentAndCourse();
        Material::create([
            'course_id' => $course->id,
            'title' => 'Normalisasi basis data',
            'summary_content' => 'Normalisasi mengurangi redundansi.',
        ]);

        $response = $this->actingAs($student)->postJson(route('consultations.store'), [
            'course_id' => $course->id,
            'question' => 'Apa manfaat normalisasi?',
        ]);

        $response->assertOk();
        $response->assertHeader('content-type', 'text/event-stream; charset=UTF-8');
        $streamedContent = $response->streamedContent();
        $consultation = AiConsultation::firstOrFail();
        $this->assertStringContainsString('event: token', $streamedContent);
        $this->assertStringContainsString('event: complete', $streamedContent);
        $this->assertStringContainsString('answerHtml', $streamedContent);
        $this->assertStringContainsString('<p>Normalisasi mengurangi redundansi data.</p>', $streamedContent);
        $this->assertStringContainsString(route('consultations.show', $consultation), $streamedContent);
        $this->assertSame($student->id, $consultation->user_id);
        $this->assertSame($course->id, $consultation->course_id);
        $this->assertSame("Normalisasi mengurangi redundansi data.\n\nRekomendasi: pelajari dependensi fungsional.", $consultation->ai_response);
        $this->assertModelExists($consultation);
    }

    public function test_groq_http_failure_sends_an_error_event_without_saving_history(): void
    {
        $this->mock(GroqStreamingClient::class, fn (MockInterface $mock) => $mock->shouldReceive('streamCompletion')->once()->andReturn(503));
        config(['services.groq.api_key' => 'test-groq-secret']);
        [$student, $course] = $this->createStudentAndCourse();

        $response = $this->actingAs($student)->postJson(route('consultations.store'), [
            'course_id' => $course->id,
            'question' => 'Jelaskan konsep basis data.',
        ]);

        $response->assertOk();
        $streamedContent = $response->streamedContent();
        $this->assertStringContainsString('event: error', $streamedContent);
        $this->assertStringContainsString('AI belum dapat menjawab saat ini', $streamedContent);
        $this->assertDatabaseCount('ai_consultations', 0);
    }

    public function test_groq_connection_failure_sends_an_error_event_without_saving_history(): void
    {
        $this->mock(GroqStreamingClient::class, fn (MockInterface $mock) => $mock->shouldReceive('streamCompletion')->once()->andThrow(new ConnectionException('TLS failed.')));
        config(['services.groq.api_key' => 'test-groq-secret']);
        [$student, $course] = $this->createStudentAndCourse();

        $response = $this->actingAs($student)->postJson(route('consultations.store'), [
            'course_id' => $course->id,
            'question' => 'Jelaskan konsep basis data.',
        ]);

        $response->assertOk();
        $this->assertStringContainsString('Koneksi HTTPS ke Groq gagal', $response->streamedContent());
        $this->assertDatabaseCount('ai_consultations', 0);
    }

    public function test_invalid_question_is_rejected_without_calling_groq(): void
    {
        [$student, $course] = $this->createStudentAndCourse();

        $response = $this->actingAs($student)->postJson(route('consultations.store'), [
            'course_id' => $course->id,
            'question' => 'abc',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('question');
        $this->assertDatabaseCount('ai_consultations', 0);
    }

    public function test_incomplete_groq_stream_is_not_saved_as_a_complete_consultation(): void
    {
        $this->mock(GroqStreamingClient::class, function (MockInterface $mock): void {
            $mock->shouldReceive('streamCompletion')
                ->once()
                ->andReturnUsing(function (array $payload, string $apiKey, callable $onChunk): int {
                    $onChunk('data: {"choices":[{"delta":{"content":"Partial answer"}}]}'."\n\n");

                    return 200;
                });
        });
        config(['services.groq.api_key' => 'test-groq-secret']);
        [$student, $course] = $this->createStudentAndCourse();

        $response = $this->actingAs($student)->postJson(route('consultations.store'), [
            'course_id' => $course->id,
            'question' => 'Jelaskan konsep basis data.',
        ]);

        $this->assertStringContainsString('Respons AI tidak lengkap', $response->streamedContent());
        $this->assertDatabaseCount('ai_consultations', 0);
    }

    public function test_answer_that_reaches_token_limit_is_not_saved_as_complete(): void
    {
        $this->mock(GroqStreamingClient::class, function (MockInterface $mock): void {
            $mock->shouldReceive('streamCompletion')
                ->once()
                ->andReturnUsing(function (array $payload, string $apiKey, callable $onChunk): int {
                    $chunk = [
                        'choices' => [[
                            'delta' => ['content' => 'Jawaban yang belum selesai'],
                            'finish_reason' => 'length',
                        ]],
                    ];
                    $onChunk('data: '.json_encode($chunk)."\n\n");

                    return 200;
                });
        });
        config(['services.groq.api_key' => 'test-groq-secret']);
        [$student, $course] = $this->createStudentAndCourse();

        $response = $this->actingAs($student)->postJson(route('consultations.store'), [
            'course_id' => $course->id,
            'question' => 'Jelaskan konsep basis data.',
        ]);

        $this->assertStringContainsString('mencapai batas panjang', $response->streamedContent());
        $this->assertDatabaseCount('ai_consultations', 0);
    }

    public function test_student_cannot_view_another_users_consultation(): void
    {
        [$owner, $course] = $this->createStudentAndCourse();
        $consultation = AiConsultation::create([
            'user_id' => $owner->id,
            'course_id' => $course->id,
            'question' => 'Pertanyaan pemilik',
            'ai_response' => 'Jawaban privat.',
        ]);
        $role = Role::where('name', 'student')->firstOrFail();
        $otherStudent = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($otherStudent)
            ->get(route('consultations.show', $consultation))
            ->assertForbidden();
    }

    public function test_consultation_answer_renders_markdown_and_strips_raw_html(): void
    {
        [$student, $course] = $this->createStudentAndCourse();
        $consultation = AiConsultation::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'question' => 'Apa konsep pentingnya?',
            'ai_response' => "# Ringkasan\n\n**Poin utama**\n\n1. Pertama\n2. Kedua\n\n<script>alert('xss')</script>",
        ]);

        $response = $this->actingAs($student)->get(route('consultations.show', $consultation));

        $response->assertOk()
            ->assertSee('<h1>Ringkasan</h1>', false)
            ->assertSee('<strong>Poin utama</strong>', false)
            ->assertSee('<ol>', false)
            ->assertDontSee('<script>alert', false);
    }

    public function test_consultation_page_uses_the_new_theme_and_prefills_the_selected_course(): void
    {
        [$student, $course] = $this->createStudentAndCourse();

        $this->actingAs($student)
            ->get(route('consultations.create', ['course_id' => $course->id]))
            ->assertOk()
            ->assertSee('Apa yang ingin kamu pahami?')
            ->assertSee('Mulai dari contoh')
            ->assertSee('Pertanyaan umum')
            ->assertSee('value="'.$course->id.'" selected', false)
            ->assertDontSee('Halaman Konsultasi AI');
    }

    /**
     * @return array{User, Course}
     */
    private function createStudentAndCourse(): array
    {
        $role = Role::firstOrCreate(['name' => 'student']);
        $student = User::factory()->create(['role_id' => $role->id]);
        $course = Course::create([
            'code' => 'DB101',
            'name' => 'Basis Data',
            'semester' => 2,
            'sks' => 3,
            'description' => 'Konsep dasar basis data relasional.',
        ]);

        return [$student, $course];
    }
}
