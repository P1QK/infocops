<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drug_request_due_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drug_approval_request_id')->constrained('drug_approval_requests')->cascadeOnDelete();
            $table->unsignedTinyInteger('line_of_therapy')->default(1);
            $table->string('previous_drug_regimen', 255);
            $table->string('duration_or_cycles', 120)->nullable();
            $table->string('treatment_response', 120)->nullable();
            $table->string('reason_for_discontinuation', 255)->nullable();
            $table->text('adverse_events_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drug_request_due_histories');
    }
};
