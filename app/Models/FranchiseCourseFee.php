<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FranchiseCourseFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'centre_id',
        'course_id',
        'admission_fee',
    ];

    protected $casts = [
        'admission_fee' => 'decimal:2',
    ];

    public function centre()
    {
        return $this->belongsTo(Centre::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
