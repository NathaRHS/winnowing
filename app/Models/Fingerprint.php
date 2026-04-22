<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fingerprint extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'hash_value',
        'position',
        'source_file',
    ];

    protected $casts = [
        'position' => 'integer',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }
}
