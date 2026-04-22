<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\PlagiarismResult;
use App\Models\Submission;

class DashboardController extends Controller
{
    public function index()
    {
        return view('teacher.dashboard', [
            'stats' => [
                'exams' => Exam::count(),
                'submissions' => Submission::count(),
                'reports' => PlagiarismResult::count(),
            ],
            'recentExams' => Exam::with('teacher')->latest()->take(6)->get(),
            'recentSubmissions' => Submission::with(['exam', 'student'])->latest()->take(8)->get(),
        ]);
    }
}
