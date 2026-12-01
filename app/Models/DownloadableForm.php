<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DownloadableForm extends Model
{
    use HasFactory;

    public const AGENCIES = [
        'สปสช. (NHSO)',
        'กรมบัญชีกลาง (OCPA)',
        'ประกันสังคม (SSS)',
        'ยาบัญชี จ(2) / อย.',
        'หน่วยเภสัชมะเร็งวิทยาคลินิก',
        'อื่นๆ',
    ];

    public const CATEGORIES = [
        'ใบขออนุมัติใช้ยารักษามะเร็ง (PA/OCPA)',
        'แบบฟอร์มต่ออายุและประเมินผลการรักษา',
        'แบบฟอร์มกำกับการใช้ยาบัญชี จ(2)',
        'เอกสารให้คำปรึกษาผู้ป่วย (Counseling)',
        'แนวทางปฏิบัติ / SOP หน่วยเภสัชกรรม',
        'อื่นๆ',
    ];

    protected $fillable = [
        'form_code',
        'title',
        'agency',
        'category',
        'drug_group',
        'version',
        'description',
        'file_path',
        'original_filename',
        'file_extension',
        'file_size',
        'download_count',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'download_count' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function getIsPdfAttribute(): bool
    {
        return strtolower((string) $this->file_extension) === 'pdf';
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
        $base = $this->form_code ? $this->form_code.'_'.pathinfo($this->original_filename, PATHINFO_FILENAME) : pathinfo($this->original_filename, PATHINFO_FILENAME);
        $clean = preg_replace('/[\\\\\/:*?"<>|]+/u', '_', trim($base));
        $clean = preg_replace('/\s+/u', '_', $clean);

        return ($clean ?: 'form_'.$this->id).'.'.strtolower($this->file_extension);
    }
}
