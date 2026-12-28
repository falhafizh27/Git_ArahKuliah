<?php

namespace Tests\Feature;

use App\Models\AiConsultation;
use App\Models\ConsultationFeedback;
use App\Models\Course;
use App\Models\Material;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_student_and_authenticates_the_user(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Nadia Mahasiswa',
            'email' => 'nadia@example.test',
            'nim' => '240001',
            'semester' => 3,
            'password' => 'rahasia-kuat-123',
            'password_confirmation' => 'rahasia-kuat-123',
        ]);

        $student = User::where('email', 'nadia@example.test')->firstOrFail();
        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($student);
        $this->assertSame('student', $student->role->name);
        $this->assertModelExists($student);
    }

    public function test_login_rejects_an_incorrect_password(): void
    {
        $role = Role::create(['name' => 'student']);
        User::factory()->create(['email' => 'nadia@example.test', 'role_id' => $role->id]);

        $response = $this->post(route('login.store'), [
            'email' => 'nadia@example.test',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
        $this->assertGuest();
    }

    public function test_student_cannot_open_admin_dashboard(): void
    {
        $role = Role::create(['name' => 'student']);
        $student = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($student)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_authenticated_student_can_render_dashboard_catalogues_and_consultation_pages(): void
    {
        $role = Role::create(['name' => 'student']);
        $student = User::factory()->create(['role_id' => $role->id]);
        $course = Course::create([
            'code' => 'WEB101',
            'name' => 'Pemrograman Web',
            'semester' => 1,
            'sks' => 3,
        ]);
        Material::create([
            'course_id' => $course->id,
            'title' => 'Pengantar web',
            'summary_content' => 'Materi pengantar.',
        ]);
        $this->actingAs($student);

        $this->get(route('dashboard'))->assertOk()->assertSee('Halo, '.$student->name);
        $this->get(route('courses.index'))->assertOk()->assertSee('Pemrograman Web');
        $this->get(route('materials.index'))->assertOk()->assertSee('Pengantar web');
        $this->get(route('consultations.index'))->assertOk();
        $this->get(route('consultations.create'))->assertOk();
    }

    public function test_admin_can_render_management_pages_and_create_course(): void
    {
        $role = Role::create(['name' => 'admin']);
        $admin = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($admin);

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.courses.index'))->assertOk();
        $this->get(route('admin.materials.index'))->assertOk();
        $this->get(route('admin.users.index'))->assertOk();
        $this->get(route('admin.consultations.index'))->assertOk();

        $this->post(route('admin.courses.store'), [
            'code' => 'MTH201',
            'name' => 'Matematika Diskrit',
            'semester' => 2,
            'sks' => 3,
            'description' => 'Dasar logika matematika.',
        ])->assertRedirect(route('admin.courses.index'));

        $this->assertDatabaseHas('courses', ['code' => 'MTH201', 'name' => 'Matematika Diskrit']);
    }

    public function test_admin_dashboard_limits_recent_consultations_to_five_and_uses_account_menu(): void
    {
        $adminRole = Role::create(['name' => 'admin']);
        $studentRole = Role::create(['name' => 'student']);
        $admin = User::factory()->create(['role_id' => $adminRole->id, 'name' => 'Admin Kampus']);
        $student = User::factory()->create(['role_id' => $studentRole->id]);
        $course = Course::create([
            'code' => 'IF101',
            'name' => 'Algoritma',
            'semester' => 1,
            'sks' => 3,
        ]);

        foreach (range(1, 7) as $index) {
            AiConsultation::create([
                'user_id' => $student->id,
                'course_id' => $course->id,
                'question' => "Pertanyaan ke-{$index}",
                'ai_response' => "Jawaban ke-{$index}",
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Administrator')
            ->assertSee('Admin Kampus')
            ->assertSee('Logout')
            ->assertSee('Kelola')
            ->assertViewHas('recentConsultations', fn ($items) => $items->count() === 5);
    }

    public function test_admin_consultation_log_filters_by_date_course_sort_and_shows_review(): void
    {
        $adminRole = Role::create(['name' => 'admin']);
        $studentRole = Role::create(['name' => 'student']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $student = User::factory()->create(['role_id' => $studentRole->id]);

        $courseA = Course::create(['code' => 'IF101', 'name' => 'Algoritma', 'semester' => 1, 'sks' => 3]);
        $courseB = Course::create(['code' => 'IF202', 'name' => 'Jaringan', 'semester' => 2, 'sks' => 3]);

        $older = AiConsultation::create([
            'user_id' => $student->id,
            'course_id' => $courseA->id,
            'question' => 'Pertanyaan lama algoritma',
            'ai_response' => 'Jawaban lama',
        ]);
        $older->forceFill(['created_at' => '2026-12-01 10:00:00'])->save();
        ConsultationFeedback::create([
            'consultation_id' => $older->id,
            'rating' => 5,
            'comment' => 'Penjelasan sangat runtut dan mudah dipahami.',
        ]);

        $newer = AiConsultation::create([
            'user_id' => $student->id,
            'course_id' => $courseB->id,
            'question' => 'Pertanyaan baru jaringan',
            'ai_response' => 'Jawaban baru',
        ]);
        $newer->forceFill(['created_at' => '2026-12-20 14:00:00'])->save();

        $this->actingAs($admin)
            ->get(route('admin.consultations.index', ['sort' => 'oldest']))
            ->assertOk()
            ->assertSeeInOrder(['Pertanyaan lama algoritma', 'Pertanyaan baru jaringan'])
            ->assertSee('Penjelasan sangat runtut dan mudah dipahami.')
            ->assertSee('5/5');

        $this->actingAs($admin)
            ->get(route('admin.consultations.index', ['date' => '2026-12-01', 'course_id' => $courseA->id]))
            ->assertOk()
            ->assertSee('Pertanyaan lama algoritma')
            ->assertDontSee('Pertanyaan baru jaringan');
    }
}
