<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;

class ExamController extends Controller
{
    public function index()
    {
        return view('teacher.exams.index', [
            'exams' => Exam::with(['teacher', 'allowedExtensions'])
                ->withCount(['submissions', 'plagiarismResults'])
                ->latest()
                ->get(),
        ]);
    }

    public function create()
    {
        return view('teacher.exams.create');
    }

    public function show(Exam $exam)
    {
        $exam->load(['teacher', 'allowedExtensions', 'excludedFiles', 'submissions.student']);
        $exam->loadCount(['submissions', 'plagiarismResults']);

        return view('teacher.exams.show', [
            'exam' => $exam,
        ]);
    }

    public function edit(Exam $exam)
    {
        $exam->load(['allowedExtensions', 'excludedFiles']);

        return view('teacher.exams.edit', [
            'exam' => $exam,
        ]);
    }
}
