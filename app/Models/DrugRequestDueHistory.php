<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DrugRequestDueHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'drug_approval_request_id',
        'line_of_therapy',
        'previous_drug_regimen',
        'duration_or_cycles',
        'treatment_response',
        'reason_for_discontinuation',
        'adverse_events_notes',
    ];

    protected function casts(): array
    {
        return [
            'line_of_therapy' => 'integer',
        ];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(DrugApprovalRequest::class, 'drug_approval_request_id');
    }
}
