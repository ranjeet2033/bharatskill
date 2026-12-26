<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyPdfPurchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'study_pdf_id',
        'student_id',
        'order_id',
        'payment_id',
        'amount_paid',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'paid_at'     => 'datetime',
    ];

    public function studyPdf()
    {
        return $this->belongsTo(StudyPdf::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
