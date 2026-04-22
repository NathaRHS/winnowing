<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'student_id',
        'original_filename',
        'zip_path',
        'status',
        'submitted_at',
        'last_analyzed_at',
        'bloom_filter',
        'analysis_error',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'last_analyzed_at' => 'datetime',
        'bloom_filter' => 'array',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function fingerprints()
    {
        return $this->hasMany(Fingerprint::class);
    }

    public function plagiarismResultsAsA()
    {
        return $this->hasMany(PlagiarismResult::class, 'submission_a_id');
    }

    public function plagiarismResultsAsB()
    {
        return $this->hasMany(PlagiarismResult::class, 'submission_b_id');
    }
}
