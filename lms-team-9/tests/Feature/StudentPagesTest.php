<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_task_list_and_course_search_are_scoped_to_enrolled_courses(): void
    {
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $otherStudent = User::factory()->create(['role' => 'mahasiswa']);
        $course = Course::factory()->create([
            'lecturer_id' => $lecturer->id,
            'code' => 'IF204',
            'name' => 'Pemrograman Web',
            'status' => 'active',
        ]);
        $otherCourse = Course::factory()->create([
            'lecturer_id' => $lecturer->id,
            'code' => 'IF205',
            'name' => 'Basis Data',
            'status' => 'active',
        ]);
        $course->students()->attach($student->id, ['enrolled_at' => now()]);
        $otherCourse->students()->attach($otherStudent->id, ['enrolled_at' => now()]);

        Assignment::factory()->active()->create([
            'course_id' => $course->id,
            'created_by' => $lecturer->id,
            'title' => 'Tugas Pemrograman Saya',
        ]);
        Assignment::factory()->active()->create([
            'course_id' => $otherCourse->id,
            'created_by' => $lecturer->id,
            'title' => 'Tugas Basis Data Orang Lain',
        ]);

        $this->actingAs($student)
            ->get(route('tasks.index'))
            ->assertOk()
            ->assertSee('Tugas Pemrograman Saya')
            ->assertDontSee('Tugas Basis Data Orang Lain');

        $this->actingAs($student)
            ->get(route('courses.index', ['search' => 'IF204']))
            ->assertOk()
            ->assertSee('Pemrograman Web')
            ->assertDontSee('Basis Data');
    }

    public function test_student_course_tabs_profile_and_grade_summary_render(): void
    {
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id, 'status' => 'active']);
        $course->students()->attach($student->id, ['enrolled_at' => now()]);

        $this->actingAs($student)
            ->get(route('courses.show', ['course' => $course, 'tab' => 'materials']))
            ->assertOk()
            ->assertSee('Materi')
            ->assertSee('Tugas')
            ->assertSee('Peserta');

        $this->actingAs($student)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee($student->email)
            ->assertSee('Pengaturan akun');

        $assignment = Assignment::factory()->active()->create([
            'course_id' => $course->id,
            'created_by' => $lecturer->id,
            'max_score' => 80,
        ]);
        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $student->id,
            'file_path' => "submissions/{$assignment->id}/jawaban.pdf",
            'original_name' => 'jawaban.pdf',
            'file_size' => 1024,
            'submitted_at' => now(),
            'is_late' => false,
        ]);
        Grade::create([
            'submission_id' => $submission->id,
            'graded_by' => $lecturer->id,
            'score' => 64,
            'feedback' => 'Baik',
            'graded_at' => now(),
        ]);

        $this->actingAs($student)
            ->get(route('mahasiswa.grades.index'))
            ->assertOk()
            ->assertSee('80,0%')
            ->assertSee('Total SKS');
    }
}
