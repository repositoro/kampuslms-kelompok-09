<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SubmissionPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_preview_local_submission_before_sending_and_open_the_assignment_form(): void
    {
        [$lecturer, $student, , $assignment] = $this->createAssignment();

        $this->actingAs($student)
            ->get(route('mahasiswa.assignments.show', $assignment))
            ->assertOk()
            ->assertSee('Pratinjau sebelum dikirim')
            ->assertSee('name="file"', false)
            ->assertSee(route('mahasiswa.assignments.submissions.store', $assignment));
    }

    public function test_student_and_course_lecturer_can_preview_submission_but_other_users_cannot(): void
    {
        Storage::fake('local');
        [$lecturer, $student, , $assignment] = $this->createAssignment();
        $otherLecturer = User::factory()->create(['role' => 'dosen']);
        $otherStudent = User::factory()->create(['role' => 'mahasiswa']);
        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $student->id,
            'file_path' => 'submissions/'.$assignment->id.'/jawaban.pdf',
            'original_name' => 'jawaban.pdf',
            'file_size' => 12,
            'note' => 'Jawaban yang dikumpulkan',
            'submitted_at' => now(),
        ]);
        Storage::disk('local')->put($submission->file_path, '%PDF-1.4 preview');

        $this->actingAs($student)
            ->get(route('submissions.preview', $submission))
            ->assertOk()
            ->assertSee('Jawaban yang dikumpulkan')
            ->assertSee(route('submissions.preview.file', $submission));
        $this->get(route('submissions.preview.file', $submission))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename=submission.pdf');

        $this->actingAs($lecturer)
            ->get(route('submissions.preview', $submission))
            ->assertOk()
            ->assertSee('Jawaban yang dikumpulkan');
        $this->actingAs($otherLecturer)
            ->get(route('submissions.preview', $submission))
            ->assertForbidden();
        $this->actingAs($otherStudent)
            ->get(route('submissions.preview.file', $submission))
            ->assertForbidden();
    }

    private function createAssignment(): array
    {
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);
        $course->students()->attach($student->id, ['enrolled_at' => now()]);
        $assignment = Assignment::factory()->state(['status' => 'published'])->create([
            'course_id' => $course->id,
            'created_by' => $lecturer->id,
        ]);

        return [$lecturer, $student, $course, $assignment];
    }
}
