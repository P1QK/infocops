<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_medication_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_profile_id')->constrained()->cascadeOnDelete();
            $table->string('cycle_number', 50);
            $table->date('dispensed_date')->index();
            $table->string('drug_name');
            $table->string('dose', 120)->nullable();
            $table->decimal('estimated_cost', 12, 2)->nullable();
            $table->string('approval_ref', 120)->nullable();
            $table->string('pharmacist_name', 120)->nullable();
            $table->text('adverse_events')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_medication_logs');
    }
};
