<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('committee_type', 30)->nullable()->index()->after('specialty');
        });

        Schema::table('drug_request_committee_reviews', function (Blueprint $table) {
            $table->string('reviewer_committee_type', 30)->nullable()->index()->after('reviewer_user_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('committee_type');
        });

        Schema::table('drug_request_committee_reviews', function (Blueprint $table) {
            $table->dropColumn('reviewer_committee_type');
        });
    }
};
