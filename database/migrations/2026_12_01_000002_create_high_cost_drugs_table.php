<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('high_cost_drugs', function (Blueprint $table) {
            $table->id();
            $table->string('drug_code', 50)->unique();
            $table->string('generic_name', 150)->index();
            $table->string('trade_name', 150)->nullable();
            $table->string('strength_options', 255)->nullable(); // e.g. "80 mg/day, 40 mg/day"
            $table->string('clinical_group', 60)->default('Oncology')->index();
            $table->boolean('is_w34_listed')->default(false)->index();
            $table->string('w34_note', 255)->nullable();
            $table->decimal('estimated_monthly_cost', 12, 2)->nullable();
            $table->unsignedTinyInteger('max_approval_months')->default(6);
            $table->string('indication_header', 255)->nullable();
            $table->json('indication_criteria')->nullable();
            $table->string('default_cpg_ref', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('high_cost_drugs');
    }
};
