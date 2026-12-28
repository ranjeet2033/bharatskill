<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyPdf extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'course_id',
        'subject_name',
        'chapter_name',
        'price',
        'is_guest_allowed',
        'drive_url',
        'drive_file_id',
        'file_path',
        'description',
        'is_active',
        'approval_status',
        'created_by',
        'approved_by',
        'approved_at',
        'sort_order',
    ];

    protected $casts = [
        'is_active'        => 'boolean',
        'is_guest_allowed' => 'boolean',
        'price'            => 'decimal:2',
        'approved_at' => 'datetime',
        'sort_order'  => 'integer',
    ];

    /**
     * Never serialize raw Google Drive URL/ID directly to JSON responses.
     */
    protected $hidden = [
        'drive_url',
        'drive_file_id',
        'file_path',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function purchases()
    {
        return $this->hasMany(StudyPdfPurchase::class);
    }

    public function isFree(): bool
    {
        return (float) $this->price <= 0;
    }

    public function isPaid(): bool
    {
        return !$this->isFree();
    }

    public function isGuestAccessible(): bool
    {
        return (bool) $this->is_guest_allowed && $this->isFree();
    }

    public function uploadedFileDisk(): ?string
    {
        if (empty($this->file_path)) {
            return null;
        }
        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($this->file_path)) {
            return 'local';
        }
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->file_path)) {
            return 'public';
        }
        return null;
    }

    public function hasUploadedFile(): bool
    {
        return $this->uploadedFileDisk() !== null;
    }

    public function sourceType(): string
    {
        $hasDrive = !empty($this->drive_file_id) || !empty(self::extractDriveFileId($this->drive_url));
        $hasFile = $this->hasUploadedFile();
        if ($hasDrive && $hasFile) {
            return 'both';
        }
        if ($hasDrive) {
            return 'drive';
        }
        if ($hasFile) {
            return 'upload';
        }
        return 'none';
    }

    public function isPurchasedByStudent(int $studentId): bool
    {
        if ($this->isFree()) {
            return true;
        }
        return $this->purchases()
            ->where('student_id', $studentId)
            ->where('status', 'completed')
            ->exists();
    }

    public function scopeVisibleToStudents($query)
    {
        return $query->where('is_active', true)
            ->where('approval_status', 'approved');
    }

    /**
     * Extract Google Drive File ID from any common share/view/open/preview link.
     */
    public static function extractDriveFileId(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        // /file/d/{FILE_ID}/...
        if (preg_match('#/file/d/([a-zA-Z0-9_-]{10,})#', $url, $m)) {
            return $m[1];
        }

        // /d/{FILE_ID}/...
        if (preg_match('#/d/([a-zA-Z0-9_-]{10,})#', $url, $m)) {
            return $m[1];
        }

        // ?id={FILE_ID} or &id={FILE_ID}
        if (preg_match('/[?&]id=([a-zA-Z0-9_-]{10,})/', $url, $m)) {
            return $m[1];
        }

        // Raw file ID
        if (preg_match('/^[a-zA-Z0-9_-]{15,80}$/', $url)) {
            return $url;
        }

        return null;
    }

    /**
     * Return Google Drive embed preview URL (for server-side unlocked viewer ONLY).
     */
    public function getPreviewUrlAttribute(): ?string
    {
        $fileId = $this->drive_file_id ?: self::extractDriveFileId($this->drive_url);
        if (!$fileId) {
            return null;
        }
        return "https://drive.google.com/file/d/{$fileId}/preview";
    }

    /**
     * Determine whether a registered student has cleared their fees.
     */
    public static function isStudentFeePaid(Student $student): bool
    {
        $admission = $student->admissions()->with('course')->latest()->first();

        $totalFees = $admission
            ? (float) ($admission->net_fee ?: $admission->course_fee ?: ($admission->course?->course_fee ?? 0.00))
            : 0.00;
        $totalPaid = (float) $student->payments()->sum('amount');

        if ($totalFees > 0) {
            return $totalPaid >= $totalFees;
        }

        // Fallback to student_fees installments if present
        $feeRows = $student->fees()->get();
        if ($feeRows->isNotEmpty()) {
            $rowDue = (float) $feeRows->sum(fn ($f) => max(0.0, (float) $f->amount - (float) $f->paid_amount));
            return $rowDue <= 0.0;
        }

        return $totalPaid > 0;
    }

    /**
     * Verify student's entered DOB strictly in DD-MM-YYYY format against logged-in student's own DOB.
     */
    public static function matchesStudentDob(Student $student, string $dobInput): bool
    {
        if (!$student->dob) {
            return false;
        }

        $normalized = str_replace('/', '-', trim($dobInput));
        if (!preg_match('/^\d{2}-\d{2}-\d{4}$/', $normalized)) {
            return false;
        }

        try {
            $entered = Carbon::createFromFormat('d-m-Y', $normalized);
            if (!$entered || $entered->format('d-m-Y') !== $normalized) {
                return false;
            }
        } catch (\Throwable $e) {
            return false;
        }

        return $entered->toDateString() === $student->dob->toDateString();
    }
}
