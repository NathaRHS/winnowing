<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Submission;

class SubmissionController extends Controller
{
    public function index(Exam $exam)
    {
        $exam->load(['submissions.student']);

        return view('teacher.submissions.index', [
            'exam' => $exam,
            'submissions' => $exam->submissions()->with('student')->latest('submitted_at')->get(),
        ]);
    }

    public function show(Submission $submission)
    {
        $submission->load(['exam', 'student', 'fingerprints']);

        return view('teacher.submissions.show', [
            'submission' => $submission,
        ]);
    }
}
