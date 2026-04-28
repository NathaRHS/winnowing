<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\ExamController as StudentExamController;
use App\Http\Controllers\Student\SubmissionController as StudentSubmissionController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\ExamController as TeacherExamController;
use App\Http\Controllers\Teacher\ComparisonController as TeacherComparisonController;
use App\Http\Controllers\Teacher\ReportController as TeacherReportController;
use App\Http\Controllers\Teacher\SubmissionController as TeacherSubmissionController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('student')->name('student.')->group(function () {
    Route::get('/', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/exams', [StudentExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/{exam}', [StudentExamController::class, 'show'])->name('exams.show');
    Route::get('/submissions', [StudentSubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{submission}', [StudentSubmissionController::class, 'show'])->name('submissions.show');
    Route::delete('/submissions/{submission}', [StudentSubmissionController::class, 'destroy'])->name('submissions.destroy');
    Route::get('/test', [StudentExamController::class, 'test'])->name('exams.test');
});

Route::post('/student/exams/{exam}/upload', [StudentExamController::class, 'upload'])
    ->name('student.exams.upload');

Route::prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/', [TeacherDashboardController::class, 'index'])->name('dashboard');
    Route::get('/exams', [TeacherExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/create', [TeacherExamController::class, 'create'])->name('exams.create');
    Route::get('/exams/{exam}', [TeacherExamController::class, 'show'])->name('exams.show');
    Route::get('/exams/{exam}/edit', [TeacherExamController::class, 'edit'])->name('exams.edit');
    Route::get('/exams/{exam}/submissions', [TeacherSubmissionController::class, 'index'])->name('exams.submissions.index');
    Route::delete('/submissions/{submission}', [TeacherSubmissionController::class, 'destroy'])->name('submissions.destroy');
    Route::get('/exams/{exam}/comparisons/create', [TeacherComparisonController::class, 'create'])->name('exams.comparisons.create');
    Route::post('/exams/{exam}/comparisons', [TeacherComparisonController::class, 'store'])->name('exams.comparisons.store');
    Route::get('/submissions/{submission}', [TeacherSubmissionController::class, 'show'])->name('submissions.show');
    Route::get('/exams/{exam}/reports', [TeacherReportController::class, 'index'])->name('exams.reports.index');
    Route::get('/reports/{plagiarismResult}', [TeacherReportController::class, 'show'])->name('reports.show');
});
