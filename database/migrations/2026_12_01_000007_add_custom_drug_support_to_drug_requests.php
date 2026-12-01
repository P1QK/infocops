<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('high_cost_drugs', function (Blueprint $table) {
            $table->boolean('is_blank_template')->default(false)->index()->after('is_w34_listed');
        });

        Schema::table('drug_approval_requests', function (Blueprint $table) {
            $table->string('custom_drug_name', 200)->nullable()->after('high_cost_drug_id');
        });
    }

    public function down(): void
    {
        Schema::table('high_cost_drugs', function (Blueprint $table) {
            $table->dropColumn('is_blank_template');
        });

        Schema::table('drug_approval_requests', function (Blueprint $table) {
            $table->dropColumn('custom_drug_name');
        });
    }
};
