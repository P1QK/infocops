<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPERADMIN = 'superadmin';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_PHARMACIST = 'pharmacist';

    public const ROLE_PHAR_ASSIST = 'phar_assist';

    public const ROLE_PHYSICIAN = 'physician';

    public const ROLE_COMMITTEE = 'committee';

    public const ROLE_EXECUTIVE = 'executive';

    public const ALL_ROLES = [
        self::ROLE_SUPERADMIN,
        self::ROLE_ADMIN,
        self::ROLE_PHARMACIST,
        self::ROLE_PHAR_ASSIST,
        self::ROLE_PHYSICIAN,
        self::ROLE_COMMITTEE,
        self::ROLE_EXECUTIVE,
    ];

    public const ROLES = [
        self::ROLE_SUPERADMIN => 'Superadmin (ผู้ดูแลระบบสูงสุด)',
        self::ROLE_ADMIN => 'Admin (ผู้ดูแลข้อมูล)',
        self::ROLE_PHYSICIAN => 'Physician (แพทย์ผู้สั่งใช้ยา)',
        self::ROLE_COMMITTEE => 'Committee (คณะกรรมการตรวจสอบยา)',
        self::ROLE_EXECUTIVE => 'Executive (ผู้บริหารอนุมัติใช้ยา)',
        self::ROLE_PHARMACIST => 'Pharmacist (เภสัชกร)',
        self::ROLE_PHAR_ASSIST => 'Phar Assist (เจ้าพนักงานเภสัชกรรม)',
    ];

    public const ROLE_DESCRIPTIONS = [
        self::ROLE_SUPERADMIN => 'เข้าถึงข้อมูลผู้ใช้และจัดการ CRUD ข้อมูลทั้งหมดรวมถึงระบบขอใช้ยา DUE',
        self::ROLE_ADMIN => 'จัดการ CRUD ระเบียบ ผู้ป่วย แบบฟอร์ม และทะเบียนยามูลค่าสูง ยกเว้นข้อมูลผู้ใช้',
        self::ROLE_PHYSICIAN => 'ยื่นคำขอใช้ยารักษามะเร็งมูลค่าสูง (Non-OCPA) กรอก DUE และติดตามผลอนุมัติ',
        self::ROLE_COMMITTEE => 'ตรวจสอบความครบถ้วนของข้อมูล DUE ความสอดคล้อง CPG/Protocol และลงมติอนุมัติ',
        self::ROLE_EXECUTIVE => 'พิจารณาอนุมัติใช้ยาออนไลน์และดูรายงานคำขอใช้ยามูลค่าสูง',
        self::ROLE_PHARMACIST => 'ดูข้อมูล ดาวน์โหลดเอกสาร พิมพ์ใบขอใช้ยา (ใบจริง/สำเนาจัดซื้อ) และติดตามการส่งต่อ',
        self::ROLE_PHAR_ASSIST => 'ดูข้อมูล ค้นหา ดาวน์โหลดเอกสาร และพิมพ์สรุป/สำเนาได้',
    ];

    public const COMMITTEE_PHYSICIAN = 'physician';

    public const COMMITTEE_PHARMACIST = 'pharmacist';

    public const COMMITTEE_TYPES = [
        self::COMMITTEE_PHYSICIAN => 'กรรมการฝ่ายแพทย์',
        self::COMMITTEE_PHARMACIST => 'กรรมการฝ่ายเภสัชกร',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'role',
        'position',
        'license_number',
        'specialty',
        'committee_type',
        'is_active',
        'password',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isSuperadmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function canManageUsers(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    public function canManageData(): bool
    {
        return in_array($this->role, [self::ROLE_SUPERADMIN, self::ROLE_ADMIN], true);
    }

    public function canSubmitDrugRequest(): bool
    {
        return in_array($this->role, [self::ROLE_SUPERADMIN, self::ROLE_ADMIN, self::ROLE_PHYSICIAN], true);
    }

    public function canReviewDrugRequest(): bool
    {
        return in_array($this->role, [self::ROLE_SUPERADMIN, self::ROLE_COMMITTEE], true);
    }

    public function canExecutiveApprove(): bool
    {
        return in_array($this->role, [self::ROLE_SUPERADMIN, self::ROLE_EXECUTIVE], true);
    }

    public function canDispatchDrugRequest(): bool
    {
        return in_array($this->role, [self::ROLE_SUPERADMIN, self::ROLE_ADMIN, self::ROLE_PHARMACIST], true);
    }

    public function isReadOnlyStaff(): bool
    {
        return in_array($this->role, [self::ROLE_PHARMACIST, self::ROLE_PHAR_ASSIST], true);
    }

    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function getCommitteeTypeLabelAttribute(): ?string
    {
        return $this->committee_type ? (self::COMMITTEE_TYPES[$this->committee_type] ?? $this->committee_type) : null;
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function getRoleShortLabelAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_SUPERADMIN => 'Superadmin',
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_PHYSICIAN => 'Physician',
            self::ROLE_COMMITTEE => 'Committee',
            self::ROLE_EXECUTIVE => 'Executive',
            self::ROLE_PHARMACIST => 'Pharmacist',
            self::ROLE_PHAR_ASSIST => 'Phar Assist',
            default => $this->role,
        };
    }

    public function getRoleBadgeClassAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_SUPERADMIN => 'badge-purple',
            self::ROLE_ADMIN => 'badge-teal',
            self::ROLE_PHYSICIAN => 'badge-info',
            self::ROLE_COMMITTEE => 'badge-warning',
            self::ROLE_EXECUTIVE => 'badge-danger',
            self::ROLE_PHARMACIST => 'badge-success',
            self::ROLE_PHAR_ASSIST => 'badge-neutral',
            default => 'badge-neutral',
        };
    }
}
