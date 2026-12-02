<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use App\Notifications\GradeNotification;
use App\Notifications\NewAssignmentNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Build Week 14 — Test suite KampusLMS.
 *
 * Satu berkas berisi minimal 20 feature test yang mencakup alur autentikasi,
 * CRUD mata kuliah, enrollment, unggah materi, pengumpulan tugas, unduhan
 * privat, penilaian, dan notifikasi. Setiap baris pada docs/keamanan.md
 * direferensikan oleh minimal satu test di bawah ini.
 */
class BuildWeek14Test extends TestCase
{
    use RefreshDatabase;

    // ===================================================================
    // 1. Autentikasi
    // ===================================================================

    public function test_login_berhasil_mengarahkan_ke_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@kampuslms.test',
            'password' => 'rahasia123',
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => 'admin@kampuslms.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_gagal_menampilkan_pesan_error_dan_tidak_login(): void
    {
        User::factory()->create([
            'email' => 'dosen@kampuslms.test',
            'password' => 'password-benar',
            'role' => 'dosen',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'dosen@kampuslms.test',
            'password' => 'password-salah',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_akses_tanpa_login_ditolak_pada_web_dan_api(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->getJson('/api/v1/courses')->assertUnauthorized();
    }

    // ===================================================================
    // 2. CRUD mata kuliah
    // ===================================================================

    public function test_admin_dapat_membuat_mata_kuliah(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lecturer = User::factory()->create(['role' => 'dosen']);

        $this->actingAs($admin)->post('/courses', [
            'code' => 'IF-101',
            'name' => 'Algoritma dan Pemrograman',
            'description' => 'Mata kuliah dasar.',
            'sks' => 3,
            'lecturer_id' => $lecturer->id,
            'status' => 'active',
        ])->assertRedirect();

        $this->assertDatabaseHas('courses', [
            'code' => 'IF-101',
            'name' => 'Algoritma dan Pemrograman',
            'lecturer_id' => $lecturer->id,
        ]);
    }

    public function test_admin_dapat_mengubah_dan_menghapus_mata_kuliah(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);

        $this->actingAs($admin)->put("/courses/{$course->id}", [
            'name' => 'Nama Mata Kuliah Baru',
        ])->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Nama Mata Kuliah Baru',
        ]);

        $this->actingAs($admin)->delete("/courses/{$course->id}")
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_dosen_ditolak_membuat_mata_kuliah(): void
    {
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $another = User::factory()->create(['role' => 'dosen']);

        $this->actingAs($lecturer)->post('/courses', [
            'code' => 'IF-111',
            'name' => 'Tidak Boleh',
            'sks' => 3,
            'lecturer_id' => $another->id,
        ])->assertForbidden();

        $this->assertDatabaseMissing('courses', ['code' => 'IF-111']);
    }

    public function test_mahasiswa_ditolak_membuat_mata_kuliah(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $lecturer = User::factory()->create(['role' => 'dosen']);

        $this->actingAs($student)->post('/courses', [
            'code' => 'IF-112',
            'name' => 'Tidak Boleh',
            'sks' => 3,
            'lecturer_id' => $lecturer->id,
        ])->assertForbidden();

        $this->assertDatabaseMissing('courses', ['code' => 'IF-112']);
    }

    public function test_dosen_ditolak_mengubah_dan_menghapus_mata_kuliah(): void
    {
        // Baris "Course" pada docs/keamanan.md: dosen tidak boleh update/delete,
        // bahkan untuk mata kuliah yang diampunya sendiri.
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);
        Sanctum::actingAs($lecturer);

        $this->putJson("/api/v1/courses/{$course->id}", [
            'name' => 'Diubah Tanpa Izin',
        ])->assertForbidden();

        $this->deleteJson("/api/v1/courses/{$course->id}")->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $course->id]);
    }

    // ===================================================================
    // 3. Enrollment — mahasiswa hanya melihat mata kuliahnya
    // ===================================================================

    public function test_mahasiswa_hanya_melihat_mata_kuliah_yang_diikuti(): void
    {
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $diikuti = Course::factory()->create([
            'lecturer_id' => $lecturer->id,
            'name' => 'Mata Kuliah Diikuti',
        ]);
        $lain = Course::factory()->create([
            'lecturer_id' => $lecturer->id,
            'name' => 'Mata Kuliah Asing',
        ]);
        $diikuti->students()->attach($student->id, ['enrolled_at' => now()]);

        $this->actingAs($student)->get('/courses')
            ->assertOk()
            ->assertSee('Mata Kuliah Diikuti')
            ->assertDontSee('Mata Kuliah Asing');

        Sanctum::actingAs($student);
        $this->getJson('/api/v1/courses')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $diikuti->id);
    }

    public function test_mahasiswa_tidak_dapat_melihat_detail_mata_kuliah_lain(): void
    {
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);

        $this->actingAs($student)
            ->get("/courses/{$course->id}")
            ->assertForbidden();

        Sanctum::actingAs($student);
        $this->getJson("/api/v1/courses/{$course->id}")->assertForbidden();
    }

    // ===================================================================
    // 4. Unggah materi
    // ===================================================================

    public function test_dosen_pengampu_dapat_mengunggah_materi(): void
    {
        Storage::fake('local');
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);

        Sanctum::actingAs($lecturer);
        $response = $this->post("/api/v1/courses/{$course->id}/materials", [
            'title' => 'Slide Pertemuan 1',
            'description' => 'Materi pengantar.',
            'type' => 'file',
            'file' => UploadedFile::fake()->create('slide.pdf', 20, 'application/pdf'),
        ])->assertCreated();

        $material = Material::findOrFail($response->json('data.id'));
        $this->assertSame($lecturer->id, $material->uploaded_by);
        $this->assertDatabaseHas('materials', [
            'id' => $material->id,
            'course_id' => $course->id,
        ]);
        Storage::disk('local')->assertExists($material->file_path);
    }

    public function test_dosen_lain_ditolak_mengunggah_materi(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create(['role' => 'dosen']);
        $other = User::factory()->create(['role' => 'dosen']);
        $course = Course::factory()->create(['lecturer_id' => $owner->id]);

        Sanctum::actingAs($other);
        $this->post("/api/v1/courses/{$course->id}/materials", [
            'title' => 'Penyusupan',
            'type' => 'file',
            'file' => UploadedFile::fake()->create('jahat.pdf', 10, 'application/pdf'),
        ])->assertForbidden();

        $this->assertSame(0, Material::count());
    }

    public function test_mahasiswa_ditolak_mengunggah_materi(): void
    {
        Storage::fake('local');
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);
        $course->students()->attach($student->id, ['enrolled_at' => now()]);

        Sanctum::actingAs($student);
        $this->post("/api/v1/courses/{$course->id}/materials", [
            'title' => 'Penyusupan',
            'type' => 'file',
            'file' => UploadedFile::fake()->create('jahat.pdf', 10, 'application/pdf'),
        ])->assertForbidden();

        $this->assertSame(0, Material::count());
    }

    public function test_dosen_lain_ditolak_mengubah_dan_menghapus_materi(): void
    {
        // Baris "Material" pada docs/keamanan.md.
        $owner = User::factory()->create(['role' => 'dosen']);
        $other = User::factory()->create(['role' => 'dosen']);
        $course = Course::factory()->create(['lecturer_id' => $owner->id]);
        $material = Material::create([
            'course_id' => $course->id,
            'uploaded_by' => $owner->id,
            'title' => 'Materi Milik Dosen A',
            'type' => 'link',
            'external_url' => 'https://example.test/materi',
        ]);

        Sanctum::actingAs($other);
        $this->putJson("/api/v1/materials/{$material->id}", [
            'title' => 'Diubah Tanpa Izin',
        ])->assertForbidden();
        $this->deleteJson("/api/v1/materials/{$material->id}")->assertForbidden();

        $this->assertDatabaseHas('materials', [
            'id' => $material->id,
            'title' => 'Materi Milik Dosen A',
        ]);
    }

    // ===================================================================
    // 5. Pengumpulan tugas
    // ===================================================================

    public function test_mahasiswa_terdaftar_dapat_mengumpulkan_tugas(): void
    {
        Storage::fake('local');
        [$lecturer, $student, $course, $assignment] = $this->buatTugasAktif();

        $this->actingAs($student)->post("/mahasiswa/assignments/{$assignment->id}/submissions", [
            'file' => UploadedFile::fake()->create('jawaban.pdf', 30, 'application/pdf'),
            'note' => 'Jawaban saya.',
<<<<<<< HEAD
        ])->assertRedirect(route('mahasiswa.assignments.show', $assignment));
=======
    ])->assertRedirect(route('dosen.assignments.show', $assignment));
>>>>>>> 8fe9688b2802822e9fe22b4d2aa772872caf9dd6

        $submission = Submission::where('assignment_id', $assignment->id)->firstOrFail();
        $this->assertSame($student->id, $submission->user_id);
        $this->assertFalse($submission->is_late);
        $this->assertDatabaseHas('submissions', [
            'assignment_id' => $assignment->id,
            'user_id' => $student->id,
        ]);
        Storage::disk('local')->assertExists($submission->file_path);
    }

    public function test_pengumpulan_ditolak_setelah_deadline_jika_allow_late_false(): void
    {
        Storage::fake('local');
        [$lecturer, $student, $course] = $this->buatKelasTerdaftar();
        $assignment = Assignment::factory()->state(['status' => 'published'])->create([
            'course_id' => $course->id,
            'created_by' => $lecturer->id,
            'due_at' => now()->subMinute(),
            'allow_late' => false,
        ]);

        $this->from("/dosen/assignments/{$assignment->id}")
            ->actingAs($student)
            ->post("/mahasiswa/assignments/{$assignment->id}/submissions", [
                'file' => UploadedFile::fake()->create('telat.pdf', 10, 'application/pdf'),
            ])
        ->assertSessionHasErrors('file');

        $this->assertDatabaseMissing('submissions', ['assignment_id' => $assignment->id]);
    }

    public function test_mahasiswa_tidak_terdaftar_ditolak_mengumpulkan_tugas(): void
    {
        Storage::fake('local');
        [$lecturer, , $course, $assignment] = $this->buatTugasAktif();
        $other = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($other)->post("/mahasiswa/assignments/{$assignment->id}/submissions", [
            'file' => UploadedFile::fake()->create('orang-luar.pdf', 10, 'application/pdf'),
    ])->assertForbidden();

        $this->assertDatabaseMissing('submissions', ['assignment_id' => $assignment->id]);
    }

    // ===================================================================
    // 6. Unduhan privat
    // ===================================================================

    public function test_unduhan_submission_ditolak_untuk_bukan_pemilik(): void
    {
        // Baris "Submission" pada docs/keamanan.md.
        Storage::fake('local');
        [$lecturer, $student, $course, $assignment] = $this->buatTugasAktif();
        $other = User::factory()->create(['role' => 'mahasiswa']);
        $course->students()->attach($other->id, ['enrolled_at' => now()]);

        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $student->id,
            'file_path' => "submissions/{$assignment->id}/pemilik.pdf",
            'original_name' => 'pemilik.pdf',
            'file_size' => 10,
            'submitted_at' => now(),
        ]);
        Storage::disk('local')->put($submission->file_path, 'isi privat');

        $this->actingAs($other)
            ->get("/submissions/{$submission->id}/download")
            ->assertForbidden();

        $this->actingAs($student)
            ->get("/submissions/{$submission->id}/download")
            ->assertOk();
    }

    // ===================================================================
    // 7. Penilaian
    // ===================================================================

    public function test_dosen_pengampu_dapat_memberi_nilai(): void
    {
        Notification::fake();
        [$lecturer, $student, $course, $assignment] = $this->buatTugasAktif();
        $submission = $this->buatSubmission($assignment, $student);

        $this->actingAs($lecturer)->put("/dosen/submissions/{$submission->id}/grade", [
            'score' => 90,
            'feedback' => 'Sangat baik.',
        ])->assertRedirect();

        $this->assertDatabaseHas('grades', [
            'submission_id' => $submission->id,
            'graded_by' => $lecturer->id,
            'score' => 90,
        ]);
        Notification::assertSentTo($student, GradeNotification::class);
    }

    public function test_dosen_lain_ditolak_memberi_nilai(): void
    {
        // Baris "Grade" pada docs/keamanan.md.
        $other = User::factory()->create(['role' => 'dosen']);
        [$lecturer, $student, $course, $assignment] = $this->buatTugasAktif();
        $submission = $this->buatSubmission($assignment, $student);

        $this->actingAs($other)->put("/dosen/submissions/{$submission->id}/grade", [
            'score' => 100,
        ])->assertForbidden();

        $this->assertDatabaseMissing('grades', ['submission_id' => $submission->id]);
    }

    public function test_mahasiswa_ditolak_memberi_nilai(): void
    {
        [$lecturer, $student, $course, $assignment] = $this->buatTugasAktif();
        $submission = $this->buatSubmission($assignment, $student);

        $this->actingAs($student)->put("/dosen/submissions/{$submission->id}/grade", [
            'score' => 100,
        ])->assertForbidden();

        $this->assertDatabaseMissing('grades', ['submission_id' => $submission->id]);
    }

    // ===================================================================
    // 8. Notifikasi
    // ===================================================================

    public function test_notifikasi_terkirim_saat_tugas_dibuat(): void
    {
        Notification::fake();
        [$lecturer, $student, $course] = $this->buatKelasTerdaftar();

        $this->actingAs($lecturer)->post("/dosen/courses/{$course->id}/assignments", [
            'title' => 'Tugas Baru Mingguan',
            'instructions' => 'Kerjakan sesuai modul.',
            'due_at' => now()->addDays(7)->format('Y-m-d H:i:s'),
            'max_score' => 100,
            'allow_late' => true,
            'status' => 'published',
        ])->assertRedirect();

        $this->assertDatabaseHas('assignments', [
            'course_id' => $course->id,
            'title' => 'Tugas Baru Mingguan',
            'status' => 'published',
        ]);
        Notification::assertSentTo($student, NewAssignmentNotification::class);
    }

    public function test_notifikasi_terkirim_saat_nilai_diberikan(): void
    {
        Notification::fake();
        [$lecturer, $student, $course, $assignment] = $this->buatTugasAktif();
        $submission = $this->buatSubmission($assignment, $student);

        $this->actingAs($lecturer)->put("/dosen/submissions/{$submission->id}/grade", [
            'score' => 85,
            'feedback' => 'Lengkap.',
        ])->assertRedirect();

        Notification::assertSentTo(
            $student,
            GradeNotification::class,
            fn (GradeNotification $notification) => $notification->grade->submission_id === $submission->id,
        );
    }

    // ===================================================================
    // 9. IDOR pengguna (baris "User" pada docs/keamanan.md)
    // ===================================================================

    public function test_user_idor_ditolak_untuk_non_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($student)->get("/admin/users/{$admin->id}/edit")->assertForbidden();
        $this->actingAs($student)->put("/admin/users/{$admin->id}", [
            'name' => 'Diretas',
        ])->assertForbidden();
        $this->actingAs($student)->delete("/admin/users/{$admin->id}")->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => $admin->name,
        ]);
    }

    // ===================================================================
    // 10. IDOR tugas (baris "Assignment" pada docs/keamanan.md)
    // ===================================================================

    public function test_dosen_lain_ditolak_mengubah_dan_menghapus_tugas(): void
    {
        $owner = User::factory()->create(['role' => 'dosen']);
        $other = User::factory()->create(['role' => 'dosen']);
        $course = Course::factory()->create(['lecturer_id' => $owner->id]);
        $assignment = Assignment::factory()->active()->create([
            'course_id' => $course->id,
            'created_by' => $owner->id,
            'title' => 'Tugas Milik Dosen A',
        ]);

        Sanctum::actingAs($other);
        $this->putJson("/api/v1/assignments/{$assignment->id}", [
            'title' => 'Diubah Tanpa Izin',
        ])->assertForbidden();
        $this->deleteJson("/api/v1/assignments/{$assignment->id}")->assertForbidden();

        $this->assertDatabaseHas('assignments', [
            'id' => $assignment->id,
            'title' => 'Tugas Milik Dosen A',
        ]);
    }

    // ===================================================================
    // Helper
    // ===================================================================

    /**
     * @return array{0: User, 1: User, 2: Course}
     */
    private function buatKelasTerdaftar(): array
    {
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);
        $course->students()->attach($student->id, ['enrolled_at' => now()]);

        return [$lecturer, $student, $course];
    }

    /**
     * @return array{0: User, 1: User, 2: Course, 3: Assignment}
     */
    private function buatTugasAktif(): array
    {
        [$lecturer, $student, $course] = $this->buatKelasTerdaftar();
        $assignment = Assignment::factory()->active()->create([
            'course_id' => $course->id,
            'created_by' => $lecturer->id,
        ]);

        return [$lecturer, $student, $course, $assignment];
    }

    private function buatSubmission(Assignment $assignment, User $student): Submission
    {
        return Submission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $student->id,
            'file_path' => "submissions/{$assignment->id}/jawaban.pdf",
            'original_name' => 'jawaban.pdf',
            'file_size' => 1024,
            'submitted_at' => now(),
            'is_late' => false,
        ]);
    }
}
