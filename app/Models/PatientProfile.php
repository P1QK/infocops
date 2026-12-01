<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatientProfile extends Model
{
    use HasFactory;

    public const RIGHTS_TYPES = [
        'ข้าราชการ/กรมบัญชีกลาง (OCPA)',
        'หลักประกันสุขภาพแห่งชาติ สปสช. (UC)',
        'ประกันสังคม (SSS)',
        'องค์กรปกครองส่วนท้องถิ่น (อปท.)',
        'รัฐวิสาหกิจ',
        'ชำระเงินเอง/ประกันเอกชน',
    ];

    public const CANCER_STAGES = [
        'Stage I',
        'Stage II',
        'Stage III',
        'Stage IV',
        'Relapsed / Refractory',
        'Adjuvant / Neoadjuvant',
        'ไม่ระบุระยะ',
    ];

    public const TREATMENT_STATUSES = [
        'active' => 'กำลังรับการรักษา',
        'pending_approval' => 'รออนุมัติสิทธิ/ยา',
        'completed' => 'รักษาครบคอร์ส',
        'hold' => 'พักการรักษาชั่วคราว',
        'discontinued' => 'หยุดยา/สิ้นสุดแผน',
    ];

    public const GENDERS = [
        'female' => 'หญิง',
        'male' => 'ชาย',
        'other' => 'อื่นๆ',
    ];

    protected $fillable = [
        'hn',
        'cid_last4',
        'prefix',
        'first_name',
        'last_name',
        'birth_date',
        'gender',
        'weight_kg',
        'height_cm',
        'phone',
        'rights_type',
        'ocpa_pa_number',
        'approval_start_date',
        'approval_expiry_date',
        'cancer_diagnosis',
        'icd10_code',
        'cancer_stage',
        'primary_drug',
        'regimen_protocol',
        'attending_physician',
        'treatment_status',
        'allergy_history',
        'clinical_notes',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'approval_start_date' => 'date',
            'approval_expiry_date' => 'date',
            'weight_kg' => 'float',
            'height_cm' => 'float',
        ];
    }

    public function medicationLogs(): HasMany
    {
        return $this->hasMany(PatientMedicationLog::class)->orderByDesc('dispensed_date')->orderByDesc('id');
    }

    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([$this->prefix, $this->first_name, $this->last_name])));
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date ? $this->birth_date->age : null;
    }

    /**
     * Mosteller Body Surface Area formula: sqrt((height_cm * weight_kg) / 3600)
     */
    public function getBsaAttribute(): ?float
    {
        if (! $this->weight_kg || ! $this->height_cm || $this->weight_kg <= 0 || $this->height_cm <= 0) {
            return null;
        }

        return round(sqrt(($this->height_cm * $this->weight_kg) / 3600), 2);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::TREATMENT_STATUSES[$this->treatment_status] ?? $this->treatment_status;
    }

    public function getGenderLabelAttribute(): string
    {
        return self::GENDERS[$this->gender] ?? '-';
    }

    public function getApprovalAlertAttribute(): ?string
    {
        if (! $this->approval_expiry_date) {
            return null;
        }

        $daysRemaining = (int) now()->startOfDay()->diffInDays($this->approval_expiry_date->startOfDay(), false);

        if ($daysRemaining < 0) {
            return 'expired';
        }
        if ($daysRemaining <= 30) {
            return 'expiring_soon';
        }

        return 'valid';
    }

    public function getApprovalDaysRemainingAttribute(): ?int
    {
        if (! $this->approval_expiry_date) {
            return null;
        }

        return (int) now()->startOfDay()->diffInDays($this->approval_expiry_date->startOfDay(), false);
    }
}
