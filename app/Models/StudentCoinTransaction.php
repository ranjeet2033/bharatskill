<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentCoinTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'centre_id',
        'type',
        'coins',
        'rupee_value',
        'balance_after',
        'reference_no',
        'reason',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'coins' => 'integer',
            'rupee_value' => 'decimal:2',
            'balance_after' => 'integer',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function centre()
    {
        return $this->belongsTo(Centre::class);
    }
}
