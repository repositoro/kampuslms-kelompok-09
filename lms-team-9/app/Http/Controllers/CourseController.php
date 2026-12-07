<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:draft,active,archived'],
        ]);

        $courses = Course::query()
            ->forUser($user)
            ->with('lecturer')
            ->withCount('students')
            ->withCount(['assignments as published_assignments_count' => fn ($query) => $query->where('status', 'published')])
            ->when($user->role === 'mahasiswa', fn ($query) => $query->withCount([
                'assignments as submitted_assignments_count' => fn ($assignments) => $assignments
                    ->where('status', 'published')
                    ->whereHas('submissions', fn ($submissions) => $submissions->where('user_id', $user->id)),
            ]))
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(function ($courses) use ($search) {
                $courses->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            }))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('courses.index', compact('courses', 'filters'));
    }

    public function show(Request $request, Course $course)
    {
        Gate::authorize('view', $course);

        $user = $request->user();
        $tab = $request->validate([
            'tab' => ['nullable', 'in:materials,tasks,participants'],
        ])['tab'] ?? 'all';
        $showMaterials = in_array($tab, ['all', 'materials'], true);
        $showTasks = in_array($tab, ['all', 'tasks'], true);
        $showParticipants = in_array($tab, ['all', 'participants'], true);
        $course->load('lecturer')->loadCount('students');
        $canManageEnrollment = Gate::allows('manageEnrollment', $course);
        $students = $canManageEnrollment && $showParticipants
            ? $course->students()
                ->where('role', 'mahasiswa')
                ->orderBy('name')
                ->paginate(10, ['users.id', 'users.name', 'users.email'], 'students_page')
                ->withQueryString()
            : collect();
        $availableStudents = $canManageEnrollment && $showParticipants
            ? User::query()
                ->where('role', 'mahasiswa')
                ->whereDoesntHave('courses', fn ($query) => $query->where('courses.id', $course->id))
                ->orderBy('name')
                ->paginate(10, ['id', 'name', 'email'], 'available_students_page')
                ->withQueryString()
            : collect();
        $materials = $showMaterials
            ? $course->materials()->latest()->paginate(10, ['*'], 'materials_page')->withQueryString()
            : collect();
        $assignmentsQuery = $course->assignments();
        if ($user->role === 'mahasiswa') {
            $assignmentsQuery
                ->where('status', 'published')
                ->with(['submissions' => fn ($submissions) => $submissions
                    ->where('user_id', $user->id)
                    ->with('grade')]);
        }
        $assignments = $showTasks
            ? $assignmentsQuery->latest()->paginate(10, ['*'], 'assignments_page')->withQueryString()
            : collect();

        return view('courses.show', compact(
            'course',
            'canManageEnrollment',
            'availableStudents',
            'students',
            'materials',
            'assignments',
            'tab',
            'showMaterials',
            'showTasks',
            'showParticipants',
        ));
    }

    public function create()
    {
        Gate::authorize('create', Course::class);
        $lecturers = User::where('role', 'dosen')->orderBy('name')
            ->paginate(15, ['id', 'name'], 'lecturers_page')
            ->withQueryString();

        return view('courses.create', compact('lecturers'));
    }

    public function store(StoreCourseRequest $request)
    {
        Gate::authorize('create', Course::class);
        $course = Course::create($request->validated());

        return redirect()->route('courses.show', $course);
    }

    public function edit(Course $course)
    {
        Gate::authorize('update', $course);
        $lecturers = User::where('role', 'dosen')->orderBy('name')
            ->paginate(15, ['id', 'name'], 'lecturers_page')
            ->withQueryString();

        return view('courses.edit', compact('course', 'lecturers'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('update', $course);
        $course->update($request->validated());

        return redirect()->route('courses.show', $course);
    }

    public function destroy(Course $course)
    {
        Gate::authorize('delete', $course);
        $course->delete();

        return redirect()->route('courses.index');
    }
}
