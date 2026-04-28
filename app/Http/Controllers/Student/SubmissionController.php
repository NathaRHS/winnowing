<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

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

    public function destroy(Submission $submission)
    {
        $submissionId = $submission->id;

        if ($submission->zip_path) {
            Storage::delete($submission->zip_path);
        }

        $this->supprimerDossiersTemporaires($submissionId);
        $submission->delete();

        return redirect()
            ->route('student.submissions.index')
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
