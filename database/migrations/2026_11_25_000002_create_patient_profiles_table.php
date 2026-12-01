<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('hn', 50)->index();
            $table->string('cid_last4', 4)->nullable();
            $table->string('prefix', 30)->nullable();
            $table->string('first_name', 120);
            $table->string('last_name', 120);
            $table->date('birth_date')->nullable();
            $table->string('gender', 20)->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->decimal('height_cm', 5, 2)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('rights_type', 120)->index();
            $table->string('ocpa_pa_number', 120)->nullable()->index();
            $table->date('approval_start_date')->nullable();
            $table->date('approval_expiry_date')->nullable()->index();
            $table->string('cancer_diagnosis');
            $table->string('icd10_code', 20)->nullable();
            $table->string('cancer_stage', 60)->nullable();
            $table->string('primary_drug')->index();
            $table->string('regimen_protocol')->nullable();
            $table->string('attending_physician', 150)->nullable();
            $table->string('treatment_status', 30)->default('active')->index();
            $table->text('allergy_history')->nullable();
            $table->text('clinical_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_profiles');
    }
};
