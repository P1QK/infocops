<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cgd_regulations', function (Blueprint $table) {
            $table->dropUnique(['document_number']);
            $table->index('document_number');
            $table->string('clinical_group', 60)->default('Oncology')->index()->after('document_number');
            $table->string('indication_code', 120)->nullable()->index()->after('cancer_type');
        });
    }

    public function down(): void
    {
        Schema::table('cgd_regulations', function (Blueprint $table) {
            $table->dropIndex(['document_number']);
            $table->unique('document_number');
            $table->dropColumn(['clinical_group', 'indication_code']);
        });
    }
};
