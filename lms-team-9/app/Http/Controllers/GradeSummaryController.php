<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class GradeSummaryController extends Controller
{
    public function course(Course $course)
    {
        Gate::authorize('viewCourse', [Grade::class, $course]);

        $grades = Grade::with(['submission.student', 'submission.assignment'])
            ->whereHas('submission.assignment', fn ($query) => $query->where('course_id', $course->id))
            ->latest('graded_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('dosen.grades.index', compact('course', 'grades'));
    }

    public function student(Request $request)
    {
        $summary = Grade::query()
            ->join('submissions', 'submissions.id', '=', 'grades.submission_id')
            ->join('assignments', 'assignments.id', '=', 'submissions.assignment_id')
            ->where('submissions.user_id', $request->user()->id)
            ->selectRaw('AVG((1.0 * grades.score / NULLIF(assignments.max_score, 0)) * 100) as average_percentage')
            ->selectRaw('COUNT(grades.id) as graded_count')
            ->first();
        $courseCount = $request->user()->courses()->count();
        $totalCredits = $request->user()->courses()->sum('sks');

        $grades = Grade::with(['submission.assignment.course'])
            ->whereHas('submission', fn ($query) => $query->where('user_id', $request->user()->id))
            ->latest('graded_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $averagePercentage = (float) ($summary->average_percentage ?? 0);
        $gradedCount = (int) ($summary->graded_count ?? 0);

        return view('mahasiswa.grades.index', compact(
            'grades',
            'averagePercentage',
            'gradedCount',
            'courseCount',
            'totalCredits',
        ));
    }
}
