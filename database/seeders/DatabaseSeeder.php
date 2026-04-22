<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\ExamAllowedExtension;
use App\Models\ExamExcludedFile;
use App\Models\Fingerprint;
use App\Models\PlagiarismResult;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->clearTables();

        $teachers = collect([
            User::create([
                'name' => 'Prof. Alice Rakoto',
                'email' => 'alice.teacher@example.com',
                'role' => User::ROLE_TEACHER,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]),
            User::create([
                'name' => 'Prof. Bruno Andriam',
                'email' => 'bruno.teacher@example.com',
                'role' => User::ROLE_TEACHER,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]),
        ]);

        $students = collect([
            ['name' => 'Aina R.', 'email' => 'aina.student@example.com'],
            ['name' => 'Toky L.', 'email' => 'toky.student@example.com'],
            ['name' => 'Miora S.', 'email' => 'miora.student@example.com'],
            ['name' => 'Tiana H.', 'email' => 'tiana.student@example.com'],
            ['name' => 'Kanto V.', 'email' => 'kanto.student@example.com'],
            ['name' => 'Nirina P.', 'email' => 'nirina.student@example.com'],
            ['name' => 'Faly M.', 'email' => 'faly.student@example.com'],
            ['name' => 'Onja T.', 'email' => 'onja.student@example.com'],
        ])->map(function (array $student) {
            return User::create([
                'name' => $student['name'],
                'email' => $student['email'],
                'role' => User::ROLE_STUDENT,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]);
        });

        $exam1 = Exam::create([
            'title' => 'TP Laravel Blog',
            'description' => 'Mini projet CRUD Laravel avec authentification, gestion des articles et commentaires.',
            'deadline_at' => now()->addDays(10),
            'status' => 'open',
            'analysis_status' => 'pending',
            'k_gram_length' => 25,
            'window_size' => 4,
            'created_by' => $teachers[0]->id,
        ]);

        $exam2 = Exam::create([
            'title' => 'TP Système de Détection de Plagiat',
            'description' => 'Projet web avec upload ZIP, analyse différée, filtres d’extensions et tableau de résultats.',
            'deadline_at' => now()->subDays(3),
            'status' => 'closed',
            'analysis_status' => 'completed',
            'k_gram_length' => 21,
            'window_size' => 5,
            'created_by' => $teachers[1]->id,
            'analysis_started_at' => now()->subDays(2),
            'analysis_finished_at' => now()->subDay(),
        ]);

        $exam3 = Exam::create([
            'title' => 'TP API JSON PHP',
            'description' => 'Construction d’une API REST simple en PHP avec routes, validation et réponses JSON.',
            'deadline_at' => now()->addDays(5),
            'status' => 'open',
            'analysis_status' => 'processing',
            'k_gram_length' => 19,
            'window_size' => 4,
            'created_by' => $teachers[0]->id,
            'analysis_started_at' => now()->subHours(6),
        ]);

        $this->seedExamRules($exam1, ['.php', '.blade.php', '.css', '.js'], ['vendor', 'package-lock.json', 'composer.lock']);
        $this->seedExamRules($exam2, ['.php', '.html', '.css', '.js'], ['vendor', 'node_modules', 'package-lock.json']);
        $this->seedExamRules($exam3, ['.php', '.json'], ['vendor', '.env']);

        $submissions = [];

        $submissions['exam1_aina'] = $this->createSubmission($exam1, $students[0], 'aina-blog.zip', 'submitted', now()->subDays(2), [1, 0, 1, 1, 0, 1]);
        $submissions['exam1_toky'] = $this->createSubmission($exam1, $students[1], 'toky-blog.zip', 'submitted', now()->subDays(1), [0, 1, 1, 0, 1, 0]);
        $submissions['exam1_miora'] = $this->createSubmission($exam1, $students[2], 'miora-blog.zip', 'processing', now()->subHours(20), [1, 1, 0, 1, 0, 1]);
        $submissions['exam1_tiana'] = $this->createSubmission($exam1, $students[3], 'tiana-blog.zip', 'submitted', now()->subHours(16), [0, 0, 1, 1, 1, 0]);

        $submissions['exam2_aina'] = $this->createSubmission($exam2, $students[0], 'aina-plagiarism.zip', 'analyzed', now()->subDays(8), [1, 1, 1, 0, 0, 1, 0, 1], now()->subDay());
        $submissions['exam2_toky'] = $this->createSubmission($exam2, $students[1], 'toky-plagiarism.zip', 'analyzed', now()->subDays(8), [1, 1, 0, 0, 1, 1, 0, 1], now()->subDay());
        $submissions['exam2_miora'] = $this->createSubmission($exam2, $students[2], 'miora-plagiarism.zip', 'analyzed', now()->subDays(7), [0, 1, 1, 1, 0, 1, 1, 0], now()->subDay());
        $submissions['exam2_kanto'] = $this->createSubmission($exam2, $students[4], 'kanto-plagiarism.zip', 'analyzed', now()->subDays(7), [0, 1, 0, 1, 1, 0, 1, 1], now()->subDay());
        $submissions['exam2_nirina'] = $this->createSubmission($exam2, $students[5], 'nirina-plagiarism.zip', 'failed', now()->subDays(7), null, null, 'Archive invalide ou structure de projet corrompue.');

        $submissions['exam3_faly'] = $this->createSubmission($exam3, $students[6], 'faly-api.zip', 'processing', now()->subHours(9), [1, 0, 1, 0, 1, 0, 1], now()->subHours(3));
        $submissions['exam3_onja'] = $this->createSubmission($exam3, $students[7], 'onja-api.zip', 'submitted', now()->subHours(7), [0, 1, 0, 1, 0, 1, 0]);
        $submissions['exam3_tiana'] = $this->createSubmission($exam3, $students[3], 'tiana-api.zip', 'submitted', now()->subHours(6), [1, 1, 1, 0, 1, 0, 0]);

        $this->seedFingerprints($submissions['exam2_aina'], 'shared-heavy-a', 8, 12);
        $this->seedFingerprints($submissions['exam2_toky'], 'shared-heavy-a', 7, 12);
        $this->seedFingerprints($submissions['exam2_miora'], 'shared-medium-b', 5, 11);
        $this->seedFingerprints($submissions['exam2_kanto'], 'shared-medium-b', 4, 11);
        $this->seedFingerprints($submissions['exam1_aina'], 'blog-alpha', 3, 8);
        $this->seedFingerprints($submissions['exam1_toky'], 'blog-beta', 2, 8);
        $this->seedFingerprints($submissions['exam1_miora'], 'blog-gamma', 2, 8);
        $this->seedFingerprints($submissions['exam3_faly'], 'api-delta', 3, 9);
        $this->seedFingerprints($submissions['exam3_onja'], 'api-epsilon', 2, 9);
        $this->seedFingerprints($submissions['exam3_tiana'], 'api-zeta', 2, 9);

        $this->createResult($exam2, $submissions['exam2_aina'], $submissions['exam2_toky'], 86.40, 28, [
            'note' => 'Structure, contrôleurs et vues très proches.',
            'shared_hash_family' => 'shared-heavy-a',
        ]);
        $this->createResult($exam2, $submissions['exam2_miora'], $submissions['exam2_kanto'], 61.20, 19, [
            'note' => 'Ressemblance partielle sur le module de soumission.',
            'shared_hash_family' => 'shared-medium-b',
        ]);
        $this->createResult($exam2, $submissions['exam2_aina'], $submissions['exam2_miora'], 27.50, 9, [
            'note' => 'Quelques composants communs mais ensemble différent.',
        ]);
        $this->createResult($exam2, $submissions['exam2_toky'], $submissions['exam2_kanto'], 18.90, 6, [
            'note' => 'Correspondances faibles.',
        ]);
        $this->createResult($exam3, $submissions['exam3_faly'], $submissions['exam3_onja'], 0, null, [
            'note' => 'Analyse non finalisée.',
        ], 'pending');
    }

    private function clearTables()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        PlagiarismResult::truncate();
        Fingerprint::truncate();
        Submission::truncate();
        ExamExcludedFile::truncate();
        ExamAllowedExtension::truncate();
        Exam::truncate();
        User::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    private function seedExamRules(Exam $exam, array $extensions, array $excludedFiles)
    {
        foreach ($extensions as $extension) {
            ExamAllowedExtension::create([
                'exam_id' => $exam->id,
                'extension' => $extension,
            ]);
        }

        foreach ($excludedFiles as $filename) {
            ExamExcludedFile::create([
                'exam_id' => $exam->id,
                'filename' => $filename,
            ]);
        }
    }

    private function createSubmission(
        Exam $exam,
        User $student,
        string $originalFilename,
        string $status,
        $submittedAt,
        ?array $bloomFilter = null,
        $lastAnalyzedAt = null,
        ?string $analysisError = null
    ) {
        return Submission::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'original_filename' => $originalFilename,
            'zip_path' => 'submissions/exam-' . $exam->id . '/' . $originalFilename,
            'status' => $status,
            'submitted_at' => $submittedAt,
            'last_analyzed_at' => $lastAnalyzedAt,
            'bloom_filter' => $bloomFilter,
            'analysis_error' => $analysisError,
        ]);
    }

    private function seedFingerprints(Submission $submission, string $family, int $sharedCount, int $totalCount)
    {
        $records = [];

        for ($index = 0; $index < $sharedCount; $index++) {
            $records[] = [
                'submission_id' => $submission->id,
                'hash_value' => hash('sha256', $family . '-shared-' . $index),
                'position' => ($index + 1) * 14,
                'source_file' => 'resources/views/file-' . ($index + 1) . '.php',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        for ($index = $sharedCount; $index < $totalCount; $index++) {
            $records[] = [
                'submission_id' => $submission->id,
                'hash_value' => hash('sha256', 'submission-' . $submission->id . '-unique-' . $index),
                'position' => ($index + 1) * 14,
                'source_file' => 'app/Http/Controllers/Part' . ($index + 1) . '.php',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Fingerprint::insert($records);
    }

    private function createResult(
        Exam $exam,
        Submission $submissionA,
        Submission $submissionB,
        float $score,
        ?int $matchingFingerprintCount,
        array $details = [],
        string $status = 'completed'
    ) {
        $first = $submissionA->id < $submissionB->id ? $submissionA : $submissionB;
        $second = $submissionA->id < $submissionB->id ? $submissionB : $submissionA;

        return PlagiarismResult::create([
            'exam_id' => $exam->id,
            'submission_a_id' => $first->id,
            'submission_b_id' => $second->id,
            'similarity_score' => $score,
            'matching_fingerprint_count' => $matchingFingerprintCount,
            'status' => $status,
            'details' => $details,
        ]);
    }
}
