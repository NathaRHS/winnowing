<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Submission;

class SubmissionController extends Controller
{
    public function index()
    {
        return view('student.submissions.index', [
            'submissions' => Submission::with(['exam', 'student'])
                ->latest('submitted_at')
                ->paginate(12),
        ]);
    }

    public function show(Submission $submission)
    {
        $submission->load(['exam', 'student', 'fingerprints']);

        return view('student.submissions.show', [
            'submission' => $submission,
        ]);
    }
}
