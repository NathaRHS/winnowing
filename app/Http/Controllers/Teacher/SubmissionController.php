<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Submission;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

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

    public function destroy(Submission $submission)
    {
        $examId = $submission->exam_id;
        $submissionId = $submission->id;

        if ($submission->zip_path) {
            Storage::delete($submission->zip_path);
        }

        $this->supprimerDossiersTemporaires($submissionId);
        $submission->delete();

        return redirect()
            ->route('teacher.exams.submissions.index', $examId)
            ->with('success', 'Soumission supprimee avec succes.');
    }

    private function supprimerDossiersTemporaires(int $submissionId): void
    {
        $dossiers = [
            Storage::path('plagiarism/project_a/submission-' . $submissionId),
            Storage::path('plagiarism/project_b/submission-' . $submissionId),
        ];

        foreach ($dossiers as $dossier) {
            if (File::exists($dossier)) {
                File::deleteDirectory($dossier);
            }
        }
    }
}
