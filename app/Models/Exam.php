<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'deadline_at',
        'status',
        'analysis_status',
        'k_gram_length',
        'window_size',
        'created_by',
        'analysis_started_at',
        'analysis_finished_at',
    ];

    protected $casts = [
        'deadline_at' => 'datetime',
        'analysis_started_at' => 'datetime',
        'analysis_finished_at' => 'datetime',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function allowedExtensions()
    {
        return $this->hasMany(ExamAllowedExtension::class);
    }

    public function excludedFiles()
    {
        return $this->hasMany(ExamExcludedFile::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function plagiarismResults()
    {
        return $this->hasMany(PlagiarismResult::class);
    }
}
