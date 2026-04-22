<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;

class ExamController extends Controller
{
    public function index()
    {
        return view('student.exams.index', [
            'exams' => Exam::with(['allowedExtensions', 'excludedFiles', 'teacher'])
                ->orderBy('deadline_at')
                ->get(),
        ]);
    }

    public function show(Exam $exam)
    {
        $exam->load(['allowedExtensions', 'excludedFiles', 'teacher', 'submissions.student']);

        return view('student.exams.show', [
            'exam' => $exam,
        ]);
    }
}
