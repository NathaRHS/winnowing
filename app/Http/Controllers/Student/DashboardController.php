<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Submission;

class DashboardController extends Controller
{
    public function index()
    {
        return view('student.dashboard', [
            'openExams' => Exam::with('allowedExtensions')
                ->whereIn('status', ['draft', 'open'])
                ->orderBy('deadline_at')
                ->get(),
            'recentSubmissions' => Submission::with(['exam', 'student'])
                ->latest('submitted_at')
                ->take(10)
                ->get(),
        ]);
    }
}
