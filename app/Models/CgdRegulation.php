<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CgdRegulation extends Model
{
    use HasFactory;

    public const CLINICAL_GROUPS = [
        'Breast' => 'Breast (มะเร็งเต้านม)',
        'Hematology' => 'Hematology (โลหิตวิทยา)',
        'Oncology' => 'Oncology (มะเร็งวิทยา / Solid Tumors)',
        'General' => 'ทั่วไป / หลักเกณฑ์ภาพรวม OCPA',
    ];

    public const CATEGORIES = [
        'แนวทางกำกับการเบิกจ่ายยาโครงการ OCPA',
        'อัตราเบิกจ่ายค่ายาและเวชภัณฑ์',
        'แนวทางกำกับการเบิกจ่าย (PA)',
        'สิทธิและหลักเกณฑ์ค่ารักษาพยาบาล',
        'ประกาศปรับปรุง/เพิ่มเติมรายการยา',
        'อื่นๆ',
    ];

    public const CANCER_TYPES = [
        'ทุกชนิด/ทั่วไป',
        'มะเร็งเต้านม',
        'มะเร็งปอด',
        'มะเร็งลำไส้ใหญ่และไส้ตรง',
        'มะเร็งเม็ดเลือดขาว/ต่อมน้ำเหลือง',
        'มะเร็งตับและท่อน้ำดี',
        'มะเร็งรังไข่/นรีเวช',
        'มะเร็งต่อมลูกหมาก/ไต',
        'มะเร็งกระเพาะอาหาร/GIST',
        'มะเร็งไทรอยด์/ศีรษะและลำคอ',
        'อื่นๆ',
    ];

    public const STATUSES = [
        'active' => 'บังคับใช้ปัจจุบัน',
        'amended' => 'มีฉบับแก้ไขเพิ่มเติม',
        'superseded' => 'ยกเลิก/แทนที่แล้ว',
    ];

    protected $fillable = [
        'document_number',
        'clinical_group',
        'title',
        'category',
        'cancer_type',
        'indication_code',
        'related_drugs',
        'issued_date',
        'effective_date',
        'status',
        'summary',
        'file_path',
        'original_filename',
        'file_size',
        'view_count',
        'download_count',
    ];

    protected function casts(): array
    {
        return [
            'issued_date' => 'date',
            'effective_date' => 'date',
            'file_size' => 'integer',
            'view_count' => 'integer',
            'download_count' => 'integer',
        ];
    }

    public function getClinicalGroupLabelAttribute(): string
    {
        return self::CLINICAL_GROUPS[$this->clinical_group] ?? ($this->clinical_group ?: 'Oncology');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getIssuedDateThaiAttribute(): string
    {
        if (! $this->issued_date) {
            return '-';
        }

        return $this->issued_date->format('d/m/').($this->issued_date->year + 543);
    }

    public function getEffectiveDateThaiAttribute(): string
    {
        if (! $this->effective_date) {
            return '-';
        }

        return $this->effective_date->format('d/m/').($this->effective_date->year + 543);
    }

    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return $bytes.' B';
    }

    public function getSafeDownloadNameAttribute(): string
    {
        $parts = array_filter([
            $this->related_drugs ? str_replace([',', ' '], ['-', '_'], trim($this->related_drugs)) : null,
            $this->indication_code ? trim($this->indication_code) : null,
            trim($this->document_number),
        ]);
        $base = implode('_', $parts) ?: ('CGD_'.$this->id);
        $clean = preg_replace('/[\\\\\/:*?"<>|]+/u', '_', $base);
        $clean = preg_replace('/\s+/u', '_', $clean);

        return mb_substr($clean, 0, 120).'.pdf';
    }
}
