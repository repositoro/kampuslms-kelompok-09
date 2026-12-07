<?php

namespace App\Services;

use App\Models\AcademicEvent;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;

class CalendarAgenda
{
    /**
     * @return array{
     *     courses: Collection<int, Course>,
     *     assignments: Collection<int, Assignment>,
     *     events: Collection<int, AcademicEvent>
     * }
     */
    public function forRange(
        User $user,
        CarbonImmutable $start,
        CarbonImmutable $end,
        ?int $courseId = null,
    ): array {
        $courses = Course::query()
            ->forUser($user)
            ->orderBy('name')
            ->get();

        if ($courseId !== null && ! $courses->contains('id', $courseId)) {
            abort(404);
        }

        $courseIds = $courseId === null ? $courses->modelKeys() : [$courseId];
        $assignments = Assignment::query()
            ->with('course')
            ->whereIn('course_id', $courseIds)
            ->whereBetween('due_at', [$start->startOfDay(), $end->endOfDay()])
            ->when($user->role === 'mahasiswa', fn ($query) => $query->where('status', 'published'))
            ->orderBy('due_at')
            ->get();
        $events = AcademicEvent::query()
            ->whereBetween('start_at', [$start->startOfDay(), $end->endOfDay()])
            ->orderBy('start_at')
            ->get();

        return compact('courses', 'assignments', 'events');
    }
}
