<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SubmissionPreviewController extends Controller
{
    public function show(Submission $submission)
    {
        Gate::authorize('view', $submission);
        $this->ensureFileExists($submission);
        $submission->loadMissing(['assignment.course', 'student']);
        $isPdf = strtolower(pathinfo($submission->original_name, PATHINFO_EXTENSION)) === 'pdf';

        return view('submissions.preview', compact('submission', 'isPdf'));
    }

    public function file(Submission $submission): BinaryFileResponse
    {
        Gate::authorize('view', $submission);
        $this->ensureFileExists($submission);
        abort_unless(
            strtolower(pathinfo($submission->original_name, PATHINFO_EXTENSION)) === 'pdf',
            415,
        );

        return response()
            ->file(Storage::disk('local')->path($submission->file_path), [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
            ])
            ->setContentDisposition('inline', 'submission.pdf');
    }

    private function ensureFileExists(Submission $submission): void
    {
        abort_unless(
            $submission->file_path && Storage::disk('local')->exists($submission->file_path),
            404,
        );
    }
}
