<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HighCostDrug extends Model
{
    use HasFactory;

    protected $fillable = [
        'drug_code',
        'generic_name',
        'trade_name',
        'strength_options',
        'clinical_group',
        'is_w34_listed',
        'is_blank_template',
        'w34_note',
        'estimated_monthly_cost',
        'max_approval_months',
        'indication_header',
        'indication_criteria',
        'default_cpg_ref',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_w34_listed' => 'boolean',
            'is_blank_template' => 'boolean',
            'is_active' => 'boolean',
            'estimated_monthly_cost' => 'float',
            'max_approval_months' => 'integer',
            'indication_criteria' => 'array',
        ];
    }

    public function requests(): HasMany
    {
        return $this->hasMany(DrugApprovalRequest::class);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->trade_name
            ? "{$this->generic_name} ({$this->trade_name})"
            : $this->generic_name;
    }

    public function getStrengthOptionListAttribute(): array
    {
        if (! $this->strength_options) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->strength_options))));
    }
}
