<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class DrugApprovalRequest extends Model
{
    use HasFactory;

    public const STATUS_PENDING_COMMITTEE = 'pending_committee';

    public const STATUS_REVISION_REQUESTED = 'revision_requested';

    public const STATUS_COMMITTEE_APPROVED = 'committee_approved';

    public const STATUS_EXECUTIVE_APPROVED = 'executive_approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_COMPLETED = 'completed';

    public const STATUSES = [
        self::STATUS_PENDING_COMMITTEE => 'รอคณะกรรมการตรวจสอบ',
        self::STATUS_REVISION_REQUESTED => 'ส่งกลับให้แพทย์แก้ไข',
        self::STATUS_COMMITTEE_APPROVED => 'ผ่านคณะกรรมการแล้ว (พร้อมพิมพ์เอกสาร)',
        self::STATUS_REJECTED => 'ไม่อนุมัติ',
        self::STATUS_COMPLETED => 'เสร็จสมบูรณ์ (ลงนามลายลักษณ์อักษรแล้ว)',
    ];

    // Non-OCPA Rights Options
    public const RIGHTS_REIMBURSABLE = [
        'ข้าราชการ/กรมบัญชีกลาง (นอกระบบ OCPA)',
        'องค์กรปกครองส่วนท้องถิ่น อปท. (นอกระบบ OCPA)',
        'รัฐวิสาหกิจ (เบิกต้นสังกัด)',
    ];

    public const RIGHTS_SELF_PAY_FUNDS = [
        'หลักประกันสุขภาพแห่งชาติ สปสช. (UC)',
        'ประกันสังคม (SSS)',
        'ชำระเงินเอง / ประกันเอกชน / อื่นๆ',
    ];

    public const ALL_RIGHTS = [
        'ข้าราชการ/กรมบัญชีกลาง (นอกระบบ OCPA)',
        'องค์กรปกครองส่วนท้องถิ่น อปท. (นอกระบบ OCPA)',
        'รัฐวิสาหกิจ (เบิกต้นสังกัด)',
        'หลักประกันสุขภาพแห่งชาติ สปสช. (UC)',
        'ประกันสังคม (SSS)',
        'ชำระเงินเอง / ประกันเอกชน / อื่นๆ',
    ];

    public const PAY_W34_REIMBURSE = 'w34_reimburse';

    public const PAY_DIRECT_BILLING = 'direct_billing';

    public const PAY_SELF_PAY = 'self_pay_mandatory';

    public const PAYMENT_LABELS = [
        self::PAY_W34_REIMBURSE => 'ชำระเงินไปเบิกคืน (ตาม ว.34)',
        self::PAY_DIRECT_BILLING => 'เบิกผ่านระบบจ่ายตรง (ไม่มีในรายการ ว.34)',
        self::PAY_SELF_PAY => 'ผู้ป่วยชำระเงินเองทุกกรณี',
    ];

    public const NED_REASONS = [
        'A' => 'A — เกิดอาการไม่พึงประสงค์จากยาในบัญชียาหลัก หรือแพ้ยาในบัญชียาหลัก',
        'B' => 'B — ผู้ป่วยใช้ยาในบัญชียาหลักแล้วแต่ผลการรักษาไม่บรรลุเป้าหมาย',
        'C' => 'C — ไม่มียาในบัญชียาหลักให้ใช้ แต่ผู้ป่วยมีความจำเป็นต้องใช้ยานี้ตามข้อบ่งชี้',
        'D' => 'D — ผู้ป่วยมีภาวะหรือโรคที่ห้ามใช้ยาในบัญชียาหลักอย่างสมบูรณ์ หรือมีข้อห้ามใช้ร่วมกับยาอื่น',
        'E' => 'E — ยาในบัญชียาหลักมีราคาแพงกว่า (ความคุ้มค่า)',
        'F' => 'F — ผู้ป่วยแสดงความจำนงต้องการใช้ (เบิกไม่ได้/ชำระเงินเอง)',
    ];

    public const RENEWAL_RESPONSES = ['CR', 'PR', 'SD', 'PD'];

    public const CUSTOM_DRUG_GROUPS = [
        'Chemotherapy',
        'Targeted Therapy',
        'Immunotherapy',
        'Other Supportive',
    ];

    public const EXECUTIVE_DECISIONS = [
        'approved_reimbursable' => 'อนุมัติให้ใช้ยาโดยเบิกจ่ายได้ตามข้อบ่งชี้ที่ขึ้นทะเบียนกับคณะกรรมการอาหารและยา',
        'approved_non_reimbursable' => 'อนุมัติให้ใช้ยาได้โดยไม่อยู่ในข้อบ่งชี้ที่สามารถเบิกจ่ายได้',
        'approved_other' => 'อนุมัติ (อื่นๆ ตามหมายเหตุ)',
        'rejected' => 'ไม่อนุมัติให้ใช้ยา',
    ];

    protected $fillable = [
        'request_number',
        'requested_by_user_id',
        'patient_profile_id',
        'high_cost_drug_id',
        'custom_drug_name',
        'custom_drug_group',
        'custom_fda_indication',
        'hn',
        'patient_name',
        'gender',
        'weight_kg',
        'height_cm',
        'rights_type',
        'payment_classification',
        'is_w34_snapshot',
        'cancer_diagnosis',
        'cancer_stage',
        'checked_indications',
        'other_indication',
        'requested_dose',
        'monthly_cost',
        'requested_months',
        'estimated_total_cost',
        'planned_start_date',
        'request_type',
        'renewal_response',
        'ned_reason',
        'cpg_protocol_reference',
        'clinical_justification',
        'physician_name',
        'physician_license_no',
        'physician_specialty',
        'requested_date',
        'attachment_path',
        'attachment_original_name',
        'status',
        'required_committee_approvals',
        'review_round',
        'executive_user_id',
        'executive_decision_type',
        'executive_comment',
        'executive_decided_at',
        'sent_to_procurement_at',
        'procurement_dispatched_by',
        'wet_signature_completed_at',
        'wet_signature_recorded_by',
        'dispatch_notes',
    ];

    protected function casts(): array
    {
        return [
            'is_w34_snapshot' => 'boolean',
            'checked_indications' => 'array',
            'weight_kg' => 'float',
            'height_cm' => 'float',
            'monthly_cost' => 'float',
            'requested_months' => 'integer',
            'estimated_total_cost' => 'float',
            'planned_start_date' => 'date',
            'requested_date' => 'date',
            'required_committee_approvals' => 'integer',
            'review_round' => 'integer',
            'executive_decided_at' => 'datetime',
            'sent_to_procurement_at' => 'datetime',
            'wet_signature_completed_at' => 'datetime',
        ];
    }

    /**
     * Core Business Rule Engine for Non-OCPA High-Cost Oncology Drug Reimbursement:
     * - สปสช. / ประกันสังคม / ชำระเอง -> ชำระเงินเองทุกกรณี
     * - สิทธิเบิกได้ (ข้าราชการ / อปท. / รัฐวิสาหกิจ):
     *     - อยู่ในรายการ ว.34 -> ชำระเงินไปเบิกคืน (ตาม ว.34)
     *     - ไม่มีในรายการ ว.34 -> เบิกผ่านระบบจ่ายตรง
     */
    public static function determinePaymentClassification(string $rightsType, HighCostDrug $drug, ?bool $overrideW34 = null): string
    {
        if (in_array($rightsType, self::RIGHTS_REIMBURSABLE, true)) {
            $isW34 = $overrideW34 !== null ? $overrideW34 : (bool) $drug->is_w34_listed;

            return $isW34 ? self::PAY_W34_REIMBURSE : self::PAY_DIRECT_BILLING;
        }

        return self::PAY_SELF_PAY;
    }

    public function getRequestedDrugDisplayNameAttribute(): string
    {
        if ($this->custom_drug_name) {
            return $this->custom_drug_name;
        }

        return $this->drug?->display_name ?? '-';
    }

    public static function generateRequestNumber(): string
    {
        $thaiYear = now()->year + 543;
        $prefix = 'DUE-'.$thaiYear.'-';
        $latest = self::where('request_number', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('request_number');

        $nextSeq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $m)) {
            $nextSeq = ((int) $m[1]) + 1;
        }

        return $prefix.str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_user_id');
    }

    public function patientProfile(): BelongsTo
    {
        return $this->belongsTo(PatientProfile::class);
    }

    public function drug(): BelongsTo
    {
        return $this->belongsTo(HighCostDrug::class, 'high_cost_drug_id');
    }

    public function executive(): BelongsTo
    {
        return $this->belongsTo(User::class, 'executive_user_id');
    }

    public function procurementDispatcher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'procurement_dispatched_by');
    }

    public function wetSignatureRecorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'wet_signature_recorded_by');
    }

    public function dueHistories(): HasMany
    {
        return $this->hasMany(DrugRequestDueHistory::class)->orderBy('line_of_therapy')->orderBy('id');
    }

    public function committeeReviews(): HasMany
    {
        return $this->hasMany(DrugRequestCommitteeReview::class)->orderByDesc('review_round')->orderBy('reviewed_at');
    }

    public function currentRoundReviews(): HasMany
    {
        return $this->hasMany(DrugRequestCommitteeReview::class)
            ->where('review_round', $this->review_round)
            ->orderBy('reviewed_at');
    }

    public function getBsaAttribute(): ?float
    {
        if (! $this->weight_kg || ! $this->height_cm || $this->weight_kg <= 0 || $this->height_cm <= 0) {
            return null;
        }

        return round(sqrt(($this->height_cm * $this->weight_kg) / 3600), 2);
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::PAYMENT_LABELS[$this->payment_classification] ?? $this->payment_classification;
    }

    public function getPaymentBadgeClassAttribute(): string
    {
        return match ($this->payment_classification) {
            self::PAY_W34_REIMBURSE => 'badge-warning',
            self::PAY_DIRECT_BILLING => 'badge-success',
            self::PAY_SELF_PAY => 'badge-danger',
            default => 'badge-neutral',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_COMMITTEE => 'badge-warning',
            self::STATUS_REVISION_REQUESTED => 'badge-danger',
            self::STATUS_COMMITTEE_APPROVED => 'badge-info',
            self::STATUS_EXECUTIVE_APPROVED => 'badge-teal',
            self::STATUS_COMPLETED => 'badge-success',
            self::STATUS_REJECTED => 'badge-danger',
            default => 'badge-neutral',
        };
    }

    public function getCurrentApprovalCountAttribute(): int
    {
        return ($this->has_physician_approval ? 1 : 0) + ($this->has_pharmacist_approval ? 1 : 0);
    }

    public function getHasPhysicianApprovalAttribute(): bool
    {
        return $this->committeeReviews
            ->where('review_round', $this->review_round)
            ->where('decision', 'approved')
            ->where('reviewer_committee_type', User::COMMITTEE_PHYSICIAN)
            ->isNotEmpty();
    }

    public function getHasPharmacistApprovalAttribute(): bool
    {
        return $this->committeeReviews
            ->where('review_round', $this->review_round)
            ->where('decision', 'approved')
            ->where('reviewer_committee_type', User::COMMITTEE_PHARMACIST)
            ->isNotEmpty();
    }

    public function isSelfRequestByPhysician(User $user, ?string $committeeType = null): bool
    {
        $effectiveType = $committeeType ?: $user->effectiveCommitteeType();
        $isPhysicianReviewer = $user->role === User::ROLE_PHYSICIAN_COMMITTEE
            || $effectiveType === User::COMMITTEE_PHYSICIAN;

        if (! $isPhysicianReviewer) {
            return false;
        }

        if ((int) $this->requested_by_user_id === (int) $user->id) {
            return true;
        }

        if (
            filled($user->license_number)
            && filled($this->physician_license_no)
            && mb_strtolower(trim($user->license_number)) === mb_strtolower(trim($this->physician_license_no))
        ) {
            return true;
        }

        return false;
    }

    public function isPrintableForProcurementAndExecutive(): bool
    {
        return in_array($this->status, [
            self::STATUS_COMMITTEE_APPROVED,
            self::STATUS_EXECUTIVE_APPROVED,
            self::STATUS_COMPLETED,
        ], true);
    }

    public function formatThaiDate(?Carbon $date): string
    {
        if (! $date) {
            return '-';
        }

        return $date->format('d/m/').($date->year + 543);
    }
}
