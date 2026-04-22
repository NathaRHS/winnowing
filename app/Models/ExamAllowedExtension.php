<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamAllowedExtension extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'extension',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
