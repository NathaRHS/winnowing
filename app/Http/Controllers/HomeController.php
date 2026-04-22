<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\PlagiarismResult;
use App\Models\Submission;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'stats' => [
                'teachers' => User::where('role', User::ROLE_TEACHER)->count(),
                'students' => User::where('role', User::ROLE_STUDENT)->count(),
                'exams' => Exam::count(),
                'submissions' => Submission::count(),
                'results' => PlagiarismResult::count(),
            ],
        ]);
    }
}
