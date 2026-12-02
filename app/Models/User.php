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

    public const ROLE_PHYSICIAN = 'physician';

    public const ROLE_PHYSICIAN_COMMITTEE = 'physician_committee';

    public const ROLE_PHARMACIST_COMMITTEE = 'pharmacist_committee';

    public const ROLE_PHAR_ASSIST = 'phar_assist';

    public const ALL_ROLES = [
        self::ROLE_SUPERADMIN,
        self::ROLE_ADMIN,
        self::ROLE_PHYSICIAN,
        self::ROLE_PHYSICIAN_COMMITTEE,
        self::ROLE_PHARMACIST_COMMITTEE,
        self::ROLE_PHAR_ASSIST,
    ];

    public const ROLES = [
        self::ROLE_SUPERADMIN => 'Superadmin (ผู้ดูแลระบบสูงสุด)',
        self::ROLE_ADMIN => 'Admin (ผู้ดูแลข้อมูล)',
        self::ROLE_PHYSICIAN => 'Physician / Doctor (แพทย์ผู้สั่งใช้ยา)',
        self::ROLE_PHYSICIAN_COMMITTEE => 'Physician / Committee (แพทย์คณะกรรมการ)',
        self::ROLE_PHARMACIST_COMMITTEE => 'Pharmacist / Committee (เภสัชกรคณะกรรมการ)',
        self::ROLE_PHAR_ASSIST => 'Phar Assist (เจ้าพนักงานเภสัชกรรม)',
    ];

    public const ROLE_DESCRIPTIONS = [
        self::ROLE_SUPERADMIN => 'เข้าถึงและจัดการข้อมูลได้ทั้งหมด รวมถึงข้อมูลผู้ใช้งานระบบ',
        self::ROLE_ADMIN => 'เข้าถึงและจัดการข้อมูลได้ทั้งหมด ยกเว้นข้อมูลผู้ใช้งานระบบ',
        self::ROLE_PHYSICIAN => 'เข้าดูข้อมูลได้ทั้งหมด และยื่นคำขออนุมัติใช้ยารักษามะเร็งมูลค่าสูง (DUE) ได้',
        self::ROLE_PHYSICIAN_COMMITTEE => 'เข้าดูข้อมูลได้ทั้งหมด ยื่นคำขออนุมัติใช้ยาได้ และลงมติอนุมัติการใช้ยา (ฝ่ายแพทย์) ได้',
        self::ROLE_PHARMACIST_COMMITTEE => 'เข้าดูข้อมูลได้ทั้งหมด ลงมติอนุมัติการขอใช้ยา (ฝ่ายเภสัชกร) และบันทึกการส่งต่อเอกสารได้',
        self::ROLE_PHAR_ASSIST => 'เข้าดูข้อมูล ค้นหา ดาวน์โหลด และพิมพ์เอกสารได้ทั้งหมดเท่านั้น (Read-only)',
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
        return in_array($this->role, [
            self::ROLE_SUPERADMIN,
            self::ROLE_ADMIN,
            self::ROLE_PHYSICIAN,
            self::ROLE_PHYSICIAN_COMMITTEE,
        ], true);
    }

    public function canReviewDrugRequest(): bool
    {
        return in_array($this->role, [
            self::ROLE_SUPERADMIN,
            self::ROLE_ADMIN,
            self::ROLE_PHYSICIAN_COMMITTEE,
            self::ROLE_PHARMACIST_COMMITTEE,
        ], true);
    }

    public function canDispatchDrugRequest(): bool
    {
        return in_array($this->role, [
            self::ROLE_SUPERADMIN,
            self::ROLE_ADMIN,
            self::ROLE_PHARMACIST_COMMITTEE,
        ], true);
    }

    public function isReadOnlyStaff(): bool
    {
        return $this->role === self::ROLE_PHAR_ASSIST;
    }

    public function effectiveCommitteeType(): ?string
    {
        return match ($this->role) {
            self::ROLE_PHYSICIAN_COMMITTEE => self::COMMITTEE_PHYSICIAN,
            self::ROLE_PHARMACIST_COMMITTEE => self::COMMITTEE_PHARMACIST,
            default => $this->committee_type ?: null,
        };
    }

    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function getCommitteeTypeLabelAttribute(): ?string
    {
        $type = $this->effectiveCommitteeType();

        return $type ? (self::COMMITTEE_TYPES[$type] ?? $type) : null;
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
            self::ROLE_PHYSICIAN => 'Physician / Doctor',
            self::ROLE_PHYSICIAN_COMMITTEE => 'Physician / Committee',
            self::ROLE_PHARMACIST_COMMITTEE => 'Pharmacist / Committee',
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
            self::ROLE_PHYSICIAN_COMMITTEE => 'badge-warning',
            self::ROLE_PHARMACIST_COMMITTEE => 'badge-success',
            self::ROLE_PHAR_ASSIST => 'badge-neutral',
            default => 'badge-neutral',
        };
    }
}
