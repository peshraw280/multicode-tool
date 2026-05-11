<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('plan_change_requests')) {
            return;
        }

        DB::table('plan_change_requests')
            ->where('target_plan', 'gold')
            ->update([
                'currency' => 'IQD',
                'amount' => 0,
            ]);

        DB::table('plan_change_requests')
            ->where('target_plan', 'bronze')
            ->update([
                'currency' => 'IQD',
                'amount' => 7500,
            ]);

        DB::table('plan_change_requests')
            ->where('target_plan', 'platinum')
            ->update([
                'currency' => 'IQD',
                'amount' => 15000,
            ]);
    }

    public function down(): void
    {
        // No rollback because previous currency/amount values are not recoverable.
    }
};
