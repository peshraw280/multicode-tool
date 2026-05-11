<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('total_saved_codes')->default(0)->after('plan');
        });

        if (Schema::hasTable('qr_codes')) {
            $counts = DB::table('qr_codes')
                ->select('user_id', DB::raw('COUNT(*) as total'))
                ->whereNotNull('user_id')
                ->groupBy('user_id')
                ->get();

            foreach ($counts as $row) {
                DB::table('users')
                    ->where('id', $row->user_id)
                    ->update(['total_saved_codes' => (int) $row->total]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('total_saved_codes');
        });
    }
};

