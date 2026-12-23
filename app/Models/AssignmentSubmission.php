<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignmentSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'study_material_id',
        'student_id',
        'centre_id',
        'submission_text',
        'file_path',
        'marks',
        'max_marks',
        'feedback',
        'graded_by',
        'graded_at',
        'submitted_at',
    ];

    protected $casts = [
        'marks'        => 'decimal:2',
        'max_marks'    => 'decimal:2',
        'graded_at'    => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function material()
    {
        return $this->belongsTo(StudyMaterial::class, 'study_material_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function grader()
    {
        return $this->belongsTo(User::class, 'graded_by');
    }
}
