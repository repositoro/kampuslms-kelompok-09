<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:all,pending,submitted,graded'],
        ]);
        $status = $filters['status'] ?? 'all';
        $user = $request->user();

        $assignments = Assignment::query()
            ->with('course')
            ->whereHas('course', fn ($query) => $query->forUser($user))
            ->when($user->role === 'mahasiswa', fn ($query) => $query
                ->where('status', 'published')
                ->with(['submissions' => fn ($submissions) => $submissions
                    ->where('user_id', $user->id)
                    ->with('grade')]))
            ->when($user->role !== 'mahasiswa', fn ($query) => $query
                ->withCount([
                    'submissions',
                    'grades',
                    'submissions as pending_submissions_count' => fn ($submissions) => $submissions->whereDoesntHave('grade'),
                ]))
            ->when($status !== 'all', function ($query) use ($status, $user) {
                if ($user->role === 'mahasiswa') {
                    if ($status === 'pending') {
                        $query->whereDoesntHave('submissions', fn ($submissions) => $submissions->where('user_id', $user->id));
                    } elseif ($status === 'submitted') {
                        $query->whereHas('submissions', fn ($submissions) => $submissions
                            ->where('user_id', $user->id)
                            ->whereDoesntHave('grade'));
                    } else {
                        $query->whereHas('submissions', fn ($submissions) => $submissions
                            ->where('user_id', $user->id)
                            ->whereHas('grade'));
                    }

                    return;
                }

                if ($status === 'pending') {
                    $query->whereHas('submissions', fn ($submissions) => $submissions->whereDoesntHave('grade'));
                } elseif ($status === 'submitted') {
                    $query->whereHas('submissions');
                } else {
                    $query->whereHas('grades');
                }
            })
            ->orderBy('due_at')
            ->paginate(15)
            ->withQueryString();

        return view('tasks.index', compact('assignments', 'status'));
    }
}
