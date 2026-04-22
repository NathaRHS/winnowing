<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\PlagiarismResult;

class ReportController extends Controller
{
    public function index(Exam $exam)
    {
        return view('teacher.reports.index', [
            'exam' => $exam,
            'results' => $exam->plagiarismResults()
                ->with(['submissionA.student', 'submissionB.student'])
                ->orderByDesc('similarity_score')
                ->get(),
        ]);
    }

    public function show(PlagiarismResult $plagiarismResult)
    {
        $plagiarismResult->load([
            'exam',
            'submissionA.student',
            'submissionA.exam',
            'submissionB.student',
            'submissionB.exam',
        ]);

        return view('teacher.reports.show', [
            'result' => $plagiarismResult,
        ]);
    }
}
