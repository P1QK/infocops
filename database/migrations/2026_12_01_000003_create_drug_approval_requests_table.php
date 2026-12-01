<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drug_approval_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number', 50)->unique();
            $table->foreignId('requested_by_user_id')->constrained('users');
            $table->foreignId('patient_profile_id')->nullable()->constrained('patient_profiles')->nullOnDelete();
            $table->foreignId('high_cost_drug_id')->constrained('high_cost_drugs');

            // Patient snapshot (manual or linked)
            $table->string('hn', 50)->index();
            $table->string('patient_name', 200);
            $table->string('gender', 20)->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->decimal('height_cm', 5, 2)->nullable();
            $table->string('rights_type', 120)->index();

            // Non-OCPA Reimbursement Determination Snapshot
            $table->string('payment_classification', 50)->index(); // w34_reimburse | direct_billing | self_pay_mandatory
            $table->boolean('is_w34_snapshot')->default(false);

            // Clinical & Drug Request Details (matched to Sawanpracharuk Hospital DUE form)
            $table->string('cancer_diagnosis', 255);
            $table->string('cancer_stage', 60)->nullable();
            $table->json('checked_indications')->nullable();
            $table->text('other_indication')->nullable();
            $table->string('requested_dose', 150)->nullable();
            $table->decimal('monthly_cost', 12, 2)->nullable();
            $table->unsignedTinyInteger('requested_months')->default(6);
            $table->decimal('estimated_total_cost', 12, 2)->nullable();
            $table->date('planned_start_date')->nullable();

            // Renewal & NED & DUE
            $table->string('request_type', 20)->default('initial'); // initial | renewal
            $table->string('renewal_response', 10)->nullable(); // CR | PR | SD | PD
            $table->string('ned_reason', 10)->nullable(); // A | B | C | D | E | F
            $table->string('cpg_protocol_reference', 255)->nullable();
            $table->text('clinical_justification')->nullable();

            // Physician certification snapshot
            $table->string('physician_name', 150);
            $table->string('physician_license_no', 50)->nullable();
            $table->string('physician_specialty', 120)->nullable();
            $table->date('requested_date');

            // Supporting PDF attachment
            $table->string('attachment_path')->nullable();
            $table->string('attachment_original_name')->nullable();

            // Workflow Status & Quorum
            $table->string('status', 35)->default('pending_committee')->index();
            // pending_committee | revision_requested | committee_approved | executive_approved | rejected | completed
            $table->unsignedTinyInteger('required_committee_approvals')->default(2);
            $table->unsignedTinyInteger('review_round')->default(1);

            // Executive Online Approval
            $table->foreignId('executive_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('executive_decision_type', 40)->nullable();
            // approved_reimbursable | approved_non_reimbursable | approved_other | rejected
            $table->text('executive_comment')->nullable();
            $table->timestamp('executive_decided_at')->nullable();

            // Pharmacist Print & Dispatch Tracking
            $table->timestamp('sent_to_procurement_at')->nullable();
            $table->foreignId('procurement_dispatched_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('wet_signature_completed_at')->nullable();
            $table->foreignId('wet_signature_recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('dispatch_notes', 500)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drug_approval_requests');
    }
};
