<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('drug_approval_requests')) {
            $executiveIds = DB::table('users')
                ->where('role', 'executive')
                ->pluck('id');

            if ($executiveIds->isNotEmpty()) {
                DB::table('drug_approval_requests')
                    ->whereIn('executive_user_id', $executiveIds)
                    ->update(['executive_user_id' => null]);
            }

            DB::table('drug_approval_requests')
                ->where('status', 'executive_approved')
                ->update([
                    'status' => 'completed',
                    'wet_signature_completed_at' => DB::raw('COALESCE(wet_signature_completed_at, executive_decided_at, CURRENT_TIMESTAMP)'),
                ]);
        }

        if (Schema::hasTable('users')) {
            DB::table('users')
                ->where('role', 'committee')
                ->where('committee_type', 'pharmacist')
                ->update([
                    'role' => 'pharmacist_committee',
                    'committee_type' => 'pharmacist',
                ]);

            DB::table('users')
                ->where('role', 'committee')
                ->update([
                    'role' => 'physician_committee',
                    'committee_type' => 'physician',
                ]);

            DB::table('users')
                ->where('role', 'pharmacist')
                ->update([
                    'role' => 'pharmacist_committee',
                    'committee_type' => 'pharmacist',
                ]);

            DB::table('users')
                ->where('role', 'executive')
                ->delete();
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users')) {
            DB::table('users')
                ->where('role', 'physician_committee')
                ->update([
                    'role' => 'committee',
                    'committee_type' => 'physician',
                ]);

            DB::table('users')
                ->where('role', 'pharmacist_committee')
                ->update([
                    'role' => 'committee',
                    'committee_type' => 'pharmacist',
                ]);
        }
    }
};
