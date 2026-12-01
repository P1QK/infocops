<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('drug_approval_requests', function (Blueprint $table) {
            $table->string('custom_drug_group', 80)->nullable()->after('custom_drug_name');
            $table->text('custom_fda_indication')->nullable()->after('custom_drug_group');
        });
    }

    public function down(): void
    {
        Schema::table('drug_approval_requests', function (Blueprint $table) {
            $table->dropColumn(['custom_drug_group', 'custom_fda_indication']);
        });
    }
};
