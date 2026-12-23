<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'centre_id',
        'course_id',
        'batch_id',
        'course_subject_id',
        'title',
        'slug',
        'material_type',
        'file_path',
        'external_url',
        'due_date',
        'class_link',
        'file_size',
        'description',
        'uploaded_by',
        'status',
        'is_free',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'status'   => 'boolean',
            'is_free'  => 'boolean',
            'due_date' => 'date',
        ];
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class, 'study_material_id');
    }

    public function centre()
    {
        return $this->belongsTo(Centre::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function subject()
    {
        return $this->belongsTo(CourseSubject::class, 'course_subject_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
