<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Services\PlagiarismChecker;
use Illuminate\Http\Request;
use RuntimeException;

class ComparisonController extends Controller
{
    public function create(Exam $exam)
    {
        return view('teacher.comparisons.create', [
            'exam' => $exam,
            'submissions' => $this->getExamSubmissions($exam),
            'comparisonPreview' => null,
        ]);
    }

    public function store(Request $request, Exam $exam, PlagiarismChecker $checker)
    {
        $validated = $request->validate([
            'submission_a_id' => ['required', 'integer', 'different:submission_b_id'],
            'submission_b_id' => ['required', 'integer'],
            'method' => ['required', 'in:jaccard,winnowing'],
        ]);

        $submissionA = $exam->submissions()
            ->with('student')
            ->findOrFail($validated['submission_a_id']);

        $submissionB = $exam->submissions()
            ->with('student')
            ->findOrFail($validated['submission_b_id']);

        try {
            $comparisonPreview = $validated['method'] === 'winnowing'
                ? $checker->faireWinnowing($submissionA, $submissionB)
                : $checker->faireJaccard($submissionA, $submissionB);
        } catch (RuntimeException $exception) {
            return back()
                ->withErrors(['comparison' => $exception->getMessage()])
                ->withInput();
        }

        return view('teacher.comparisons.create', [
        
            'exam' => $exam,
            'submissions' => $this->getExamSubmissions($exam),
            'comparisonPreview' => $comparisonPreview,
        ]);
    }

    private function getExamSubmissions(Exam $exam)
    {
        return $exam->submissions()
            ->with('student')
            ->orderBy('original_filename')
            ->get();
    }
}
