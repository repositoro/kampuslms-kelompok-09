<?php

namespace App\Http\Controllers;

use App\Exports\CalendarExcelExport;
use App\Services\CalendarAgenda;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CalendarExcelExportController extends Controller
{
    public function __invoke(Request $request, CalendarAgenda $calendarAgenda): BinaryFileResponse
    {
        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'view' => ['nullable', 'in:day,month'],
            'course_id' => ['nullable', 'integer'],
        ]);
        $view = $validated['view'] ?? 'month';
        $selectedDate = CarbonImmutable::createFromFormat(
            '!Y-m-d',
            $validated['date'] ?? now()->toDateString(),
        );
        $month = $view === 'day'
            ? $selectedDate->startOfMonth()
            : CarbonImmutable::createFromFormat('!Y-m', $validated['month'] ?? now()->format('Y-m'));
        $periodStart = $view === 'day'
            ? $selectedDate
            : $month->startOfMonth()->startOfWeek(CarbonImmutable::SUNDAY);
        $periodEnd = $view === 'day'
            ? $selectedDate
            : $month->endOfMonth()->endOfWeek(CarbonImmutable::SATURDAY);
        $courseId = isset($validated['course_id']) ? (int) $validated['course_id'] : null;
        $agenda = $calendarAgenda->forRange(
            $request->user(),
            $periodStart,
            $periodEnd,
            $courseId,
        );

        $rows = [];
        foreach ($agenda['assignments'] as $assignment) {
            $rows[] = [
                'sort' => $assignment->due_at->format('Y-m-d H:i:s'),
                'values' => [
                    $assignment->due_at->format('Y-m-d'),
                    'Tugas: '.$assignment->title,
                    $assignment->course->code.' - '.$assignment->course->name,
                    $assignment->due_at->format('Y-m-d H:i'),
                    $assignment->status === 'published' ? 'Terbit' : 'Draf',
                ],
            ];
        }

        foreach ($agenda['events'] as $event) {
            $rows[] = [
                'sort' => $event->start_at->format('Y-m-d H:i:s'),
                'values' => [
                    $event->start_at->format('Y-m-d'),
                    'Acara: '.$event->title,
                    '—',
                    $event->end_at->format('Y-m-d H:i'),
                    'Acara',
                ],
            ];
        }

        usort($rows, fn (array $first, array $second) => $first['sort'] <=> $second['sort']);

        return Excel::download(
            new CalendarExcelExport(array_column($rows, 'values')),
            'kalender-'.$month->format('Y-m').'.xlsx',
        );
    }
}
