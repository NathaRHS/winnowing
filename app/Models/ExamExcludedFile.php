<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamExcludedFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'filename',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
