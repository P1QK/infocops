<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DrugRequestCommitteeReview extends Model
{
    use HasFactory;

    public const DECISIONS = [
        'approved' => 'อนุมัติใช้ยา (ผ่านเกณฑ์ DUE & CPG/Protocol)',
        'revision_requested' => 'ส่งกลับให้แพทย์แก้ไข/เพิ่มเติมข้อมูล',
        'rejected' => 'ไม่อนุมัติ',
    ];

    protected $fillable = [
        'drug_approval_request_id',
        'reviewer_user_id',
        'reviewer_committee_type',
        'review_round',
        'is_data_complete',
        'is_cpg_compliant',
        'decision',
        'comment',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'review_round' => 'integer',
            'is_data_complete' => 'boolean',
            'is_cpg_compliant' => 'boolean',
            'reviewed_at' => 'datetime',
        ];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(DrugApprovalRequest::class, 'drug_approval_request_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_user_id');
    }

    public function getDecisionLabelAttribute(): string
    {
        return self::DECISIONS[$this->decision] ?? $this->decision;
    }

    public function getCommitteeTypeLabelAttribute(): string
    {
        return User::COMMITTEE_TYPES[$this->reviewer_committee_type] ?? ($this->reviewer?->committee_type_label ?? 'คณะกรรมการ');
    }
}
