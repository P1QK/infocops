<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drug_request_committee_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drug_approval_request_id')->constrained('drug_approval_requests')->cascadeOnDelete();
            $table->foreignId('reviewer_user_id')->constrained('users');
            $table->unsignedTinyInteger('review_round')->default(1);
            $table->boolean('is_data_complete')->default(false);
            $table->boolean('is_cpg_compliant')->default(false);
            $table->string('decision', 30); // approved | revision_requested | rejected
            $table->text('comment')->nullable();
            $table->timestamp('reviewed_at');
            $table->timestamps();

            $table->unique(['drug_approval_request_id', 'reviewer_user_id', 'review_round'], 'uq_request_reviewer_round');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drug_request_committee_reviews');
    }
};
