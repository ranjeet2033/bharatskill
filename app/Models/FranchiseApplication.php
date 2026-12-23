<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FranchiseApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_no',
        'applicant_name',
        'centre_name',
        'mobile',
        'email',
        'state_id',
        'district_id',
        'city',
        'address',
        'qualification',
        'computers_count',
        'carpet_area_sqft',
        'status',
        'workflow_stage',
        'centre_id',
        'documents_json',
        'missing_documents_note',
        'agreement_signed_at',
        'franchise_fee_amount',
        'franchise_fee_receipt',
        'training_completed_at',
        'activated_at',
        'approval_history',
        'remarks',
    ];

    protected $casts = [
        'documents_json'        => 'array',
        'approval_history'      => 'array',
        'agreement_signed_at'   => 'datetime',
        'training_completed_at' => 'datetime',
        'activated_at'          => 'datetime',
        'franchise_fee_amount'  => 'decimal:2',
    ];

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function centre()
    {
        return $this->belongsTo(Centre::class);
    }

    public function appendHistory(string $stage, string $note, ?string $actor = null): array
    {
        $history = $this->approval_history ?? [];
        $history[] = [
            'stage'      => $stage,
            'note'       => $note,
            'actor'      => $actor ?? (auth()->user()?->name ?? 'System'),
            'timestamp'  => now()->toDateTimeString(),
        ];
        return $history;
    }
}
