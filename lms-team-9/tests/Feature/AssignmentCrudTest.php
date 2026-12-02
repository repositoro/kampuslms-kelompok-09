<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AssignmentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_lecturer_can_create_and_update_assignment_using_schema_fields(): void
    {
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);
        Sanctum::actingAs($lecturer);

        $response = $this->postJson("/api/v1/courses/{$course->id}/assignments", [
            'title' => 'Tugas API',
            'instructions' => 'Kerjakan tugas.',
            'due_at' => now()->addDays(2)->toISOString(),
            'max_score' => 50,
            'allow_late' => false,
            'status' => 'published',
            'created_by' => 999,
        ])->assertCreated()
            ->assertJsonPath('data.instructions', 'Kerjakan tugas.')
            ->assertJsonPath('data.status', 'published');

        $assignmentId = $response->json('data.id');
        $this->assertDatabaseHas('assignments', [
            'id' => $assignmentId,
            'created_by' => $lecturer->id,
            'max_score' => 50,
            'allow_late' => false,
        ]);

        $this->putJson("/api/v1/assignments/{$assignmentId}", [
            'instructions' => 'Instruksi diperbarui.',
            'due_at' => now()->addDays(4)->toISOString(),
        ])->assertOk()
            ->assertJsonPath('data.instructions', 'Instruksi diperbarui.');

        $this->deleteJson("/api/v1/assignments/{$assignmentId}")->assertNoContent();
        $this->assertDatabaseMissing('assignments', ['id' => $assignmentId]);
    }

    public function test_unchecked_late_submission_option_is_saved_as_false_on_create_and_update(): void
    {
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);
        $this->actingAs($lecturer);

        $this->get("/dosen/courses/{$course->id}/assignments/create")
            ->assertOk()
            ->assertSee('name="allow_late" value="0"', false);

        $this->post("/dosen/courses/{$course->id}/assignments", [
            'title' => 'Pengumpulan Tepat Waktu',
            'instructions' => 'Kumpulkan sebelum tenggat.',
            'due_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'allow_late' => '0',
            'status' => 'draft',
        ])->assertRedirect();

        $assignment = Assignment::where('title', 'Pengumpulan Tepat Waktu')->firstOrFail();
        $this->assertFalse($assignment->allow_late);

        $this->put("/dosen/assignments/{$assignment->id}", [
            'allow_late' => '0',
        ])->assertRedirect();
        $this->assertFalse($assignment->fresh()->allow_late);
    }

    public function test_other_lecturer_cannot_create_or_update_course_assignments(): void
    {
        $owner = User::factory()->create(['role' => 'dosen']);
        $other = User::factory()->create(['role' => 'dosen']);
        $course = Course::factory()->create(['lecturer_id' => $owner->id]);
        $assignment = Assignment::factory()->create([
            'course_id' => $course->id,
            'created_by' => $owner->id,
        ]);
        Sanctum::actingAs($other);

        $this->postJson("/api/v1/courses/{$course->id}/assignments", [
            'title' => 'Tugas',
            'instructions' => 'Tidak boleh.',
            'due_at' => now()->addDay()->toISOString(),
            'status' => 'draft',
        ])->assertForbidden();
        $this->putJson("/api/v1/assignments/{$assignment->id}", [
            'title' => 'Diubah tanpa izin',
        ])->assertForbidden();
        $this->deleteJson("/api/v1/assignments/{$assignment->id}")->assertForbidden();
        $this->assertDatabaseHas('assignments', ['id' => $assignment->id]);
    }

    public function test_assignment_collection_supports_status_filter_without_exposing_drafts_to_students(): void
    {
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);
        $course->students()->attach($student->id, ['enrolled_at' => now()]);
        Assignment::factory()->draft()->create([
            'course_id' => $course->id,
            'created_by' => $lecturer->id,
        ]);
        Assignment::factory()->active()->create([
            'course_id' => $course->id,
            'created_by' => $lecturer->id,
        ]);

        Sanctum::actingAs($lecturer);
        $this->getJson("/api/v1/courses/{$course->id}/assignments?status=draft")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.status', 'draft');
        $this->getJson("/api/v1/courses/{$course->id}/assignments?status=invalid")
            ->assertUnprocessable()
            ->assertJsonValidationErrors('status');

        Sanctum::actingAs($student);
        $this->getJson("/api/v1/courses/{$course->id}/assignments?status=draft")
            ->assertOk()
            ->assertJsonCount(0, 'data');
        $this->getJson("/api/v1/courses/{$course->id}/assignments?status=published")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.status', 'published');
    }
}
