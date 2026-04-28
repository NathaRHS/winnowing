<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Submission;
use App\Models\User;
use App\Services\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
            'students' => User::where('role', User::ROLE_STUDENT)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store() {}

    public function upload(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer'],
            'fichier' => ['required', 'file', 'mimes:zip', 'max:10240'],
        ]);

        $student = User::where('role', User::ROLE_STUDENT)
            ->findOrFail($validated['student_id']);

        $file = $request->file('fichier');
        $originalName = $file->getClientOriginalName();
        $directory = 'plagiarism/submissions/exam-' . $exam->id . '/student-' . $student->id;
        $storedFilename = Str::uuid()->toString() . '.zip';

        $submission = Submission::firstOrNew([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
        ]);

        if ($submission->exists && $submission->zip_path) {
            Storage::delete($submission->zip_path);
        }

        $zipPath = $file->storeAs($directory, $storedFilename);

        $submission->fill([
            'original_filename' => $originalName,
            'zip_path' => $zipPath,
            'status' => 'pending',
            'submitted_at' => now(),
            'last_analyzed_at' => null,
            'bloom_filter' => null,
            'analysis_error' => null,
        ]);
        $submission->save();

        return redirect()
            ->route('student.exams.show', $exam)
            ->with('success', 'Archive ZIP de ' . $student->name . ' enregistree avec succes.');
    }

    public function test()
    {
        $valiny = Service::ShowName();

        return view('student.exams.test', [
            'valiny' => $valiny,
        ]);
    }
}
