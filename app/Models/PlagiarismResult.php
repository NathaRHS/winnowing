<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlagiarismResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'submission_a_id',
        'submission_b_id',
        'similarity_score',
        'matching_fingerprint_count',
        'status',
        'details',
    ];

    protected $casts = [
        'similarity_score' => 'decimal:2',
        'matching_fingerprint_count' => 'integer',
        'details' => 'array',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function submissionA()
    {
        return $this->belongsTo(Submission::class, 'submission_a_id');
    }

    public function submissionB()
    {
        return $this->belongsTo(Submission::class, 'submission_b_id');
    }
}
