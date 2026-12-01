<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientMedicationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_profile_id',
        'cycle_number',
        'dispensed_date',
        'drug_name',
        'dose',
        'estimated_cost',
        'approval_ref',
        'pharmacist_name',
        'adverse_events',
    ];

    protected function casts(): array
    {
        return [
            'dispensed_date' => 'date',
            'estimated_cost' => 'float',
        ];
    }

    public function patientProfile(): BelongsTo
    {
        return $this->belongsTo(PatientProfile::class);
    }
}
