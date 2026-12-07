<?php

namespace Tests\Feature;

use App\Exports\CalendarExcelExport;
use App\Models\AcademicEvent;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class CalendarExcelExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_writer_generates_an_xlsx_file(): void
    {
        $contents = Excel::raw(
            new CalendarExcelExport([['2026-10-12', 'Tugas: Uji', 'IF - Informatika', '2026-10-12 10:00', 'Terbit']]),
            ExcelWriter::XLSX,
        );

        $this->assertSame('PK', substr($contents, 0, 2));
    }

    public function test_student_excel_export_matches_the_selected_month_and_course_calendar_items(): void
    {
        Excel::fake();

        $student = User::factory()->create(['role' => 'mahasiswa']);
        $lecturer = User::factory()->create(['role' => 'dosen']);
        $course = Course::factory()->create(['lecturer_id' => $lecturer->id]);
        $otherCourse = Course::factory()->create([
            'lecturer_id' => User::factory()->create(['role' => 'dosen'])->id,
        ]);
        $student->courses()->attach($course);
        Assignment::factory()->create([
            'course_id' => $course->id,
            'created_by' => $lecturer->id,
            'status' => 'published',
            'due_at' => '2026-10-12 10:00:00',
            'title' => 'Tugas terlihat',
        ]);
        Assignment::factory()->create([
            'course_id' => $course->id,
            'created_by' => $lecturer->id,
            'status' => 'draft',
            'due_at' => '2026-10-13 10:00:00',
            'title' => 'Tugas draf',
        ]);
        Assignment::factory()->create([
            'course_id' => $otherCourse->id,
            'created_by' => $otherCourse->lecturer_id,
            'status' => 'published',
            'due_at' => '2026-10-14 10:00:00',
            'title' => 'Tugas mata kuliah lain',
        ]);
        Assignment::factory()->create([
            'course_id' => $course->id,
            'created_by' => $lecturer->id,
            'status' => 'published',
            'due_at' => '2026-11-10 10:00:00',
            'title' => 'Tugas bulan lain',
        ]);
        AcademicEvent::create([
            'created_by' => $lecturer->id,
            'title' => 'Acara kalender',
            'start_at' => '2026-10-20 08:00:00',
            'end_at' => '2026-10-20 10:00:00',
        ]);
        $courseName = $course->code.' - '.$course->name;
        $filters = [
            'month' => '2026-10',
            'view' => 'month',
            'course_id' => $course->id,
        ];

        $this->actingAs($student)
            ->get(route('calendar.index', $filters))
            ->assertOk()
            ->assertSee(route('calendar.export.excel', $filters));
        $this->get(route('calendar.export.excel', $filters))
            ->assertOk();

        Excel::assertDownloaded('kalender-2026-10.xlsx', function (CalendarExcelExport $export) use ($courseName): bool {
            $this->assertSame(
                ['Tanggal', 'Judul', 'Mata kuliah', 'Tenggat', 'Status'],
                $export->headings(),
            );
            $rows = $export->array();
            $this->assertContains([
                '2026-10-12',
                'Tugas: Tugas terlihat',
                $courseName,
                '2026-10-12 10:00',
                'Terbit',
            ], $rows);
            $this->assertContains([
                '2026-10-20',
                'Acara: Acara kalender',
                '—',
                '2026-10-20 10:00',
                'Acara',
            ], $rows);
            $titles = array_column($rows, 1);
            $this->assertNotContains('Tugas: Tugas draf', $titles);
            $this->assertNotContains('Tugas: Tugas mata kuliah lain', $titles);
            $this->assertNotContains('Tugas: Tugas bulan lain', $titles);

            return true;
        });
    }

    public function test_student_cannot_export_another_courses_calendar(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $course = Course::factory()->create([
            'lecturer_id' => User::factory()->create(['role' => 'dosen'])->id,
        ]);

        $this->actingAs($student)
            ->get(route('calendar.export.excel', ['course_id' => $course->id]))
            ->assertNotFound();
    }
}
